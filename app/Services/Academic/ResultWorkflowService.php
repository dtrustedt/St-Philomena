<?php

namespace App\Services\Academic;

use App\Models\Result;
use App\Models\ResultApproval;

class ResultWorkflowService
{
    public function saveDraft(Result $result, array $scores, int $userId): Result
    {
        $this->validateScores($scores);
        $total = $scores['ca_score'] + $scores['exam_score'];
        $result->fill([
            'ca_score' => $scores['ca_score'],
            'exam_score' => $scores['exam_score'],
            'total_score' => $total,
            'status' => 'draft',
            'entered_by' => $userId,
        ])->save();

        return $result;
    }

    public function submitForReview(Result $result): Result
    {
        $result->update(['status' => 'submitted', 'approval_status' => 'awaiting_hod']);
        return $result;
    }

    public function approve(Result $result, int $userId, string $stage, string $status, ?string $comment = null): void
    {
        $this->assertStageProgression($result, $stage);

        ResultApproval::create([
            'result_id' => $result->id,
            'reviewed_by' => $userId,
            'stage' => $stage,
            'status' => $status,
            'comment' => $comment,
        ]);

        if ($status === 'rejected') {
            $result->update(['status' => 'draft', 'approval_status' => 'rejected']);
            return;
        }

        if ($stage === 'hod') {
            $result->update(['approval_status' => 'awaiting_exam_officer']);
            return;
        }

        if ($stage === 'exam_officer') {
            $result->update(['approval_status' => 'awaiting_registrar']);
            return;
        }

        if ($stage === 'registrar') {
            $result->update(['status' => 'published', 'is_locked' => true, 'approval_status' => 'published']);
        }
    }

    public function validateScores(array $scores): void
    {
        foreach (['ca_score', 'exam_score'] as $field) {
            $value = $scores[$field] ?? null;
            if (!is_numeric($value) || $value < 0 || $value > 100) {
                throw new \InvalidArgumentException('Invalid '.$field.' value');
            }
        }
    }

    private function assertStageProgression(Result $result, string $stage): void
    {
        $approvedStages = $result->approvals()->where('status', 'approved')->pluck('stage')->all();

        if ($stage === 'exam_officer' && !in_array('hod', $approvedStages, true)) {
            throw new \RuntimeException('HOD approval is required before Exam Officer stage.');
        }

        if ($stage === 'registrar' && !in_array('exam_officer', $approvedStages, true)) {
            throw new \RuntimeException('Exam Officer approval is required before Registrar publication.');
        }
    }
}
