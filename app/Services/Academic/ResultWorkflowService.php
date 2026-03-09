<?php

namespace App\Services\Academic;

use App\Models\ActivityLog;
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

        $this->log($userId, 'result.draft_saved', $result->id, ['status' => 'draft']);

        return $result;
    }

    public function submitForReview(Result $result): Result
    {
        $result->update(['status' => 'submitted', 'approval_status' => 'awaiting_hod']);
        $this->log((int) ($result->entered_by ?? 0), 'result.submitted', $result->id, ['approval_status' => 'awaiting_hod']);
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
            $this->log($userId, 'result.rejected', $result->id, ['stage' => $stage]);
            return;
        }

        if ($stage === 'hod') {
            $result->update(['approval_status' => 'awaiting_exam_officer']);
            $this->log($userId, 'result.approved_hod', $result->id, []);
            return;
        }

        if ($stage === 'exam_officer') {
            $result->update(['approval_status' => 'awaiting_registrar']);
            $this->log($userId, 'result.approved_exam_officer', $result->id, []);
            return;
        }

        if ($stage === 'registrar') {
            $result->update(['status' => 'published', 'is_locked' => true, 'approval_status' => 'published']);
            $this->log($userId, 'result.published', $result->id, ['locked' => true]);
        }
    }

    public function reopen(Result $result, int $userId, string $reason = ''): Result
    {
        $result->update(['status' => 'submitted', 'is_locked' => false, 'approval_status' => 'reopened']);
        $this->log($userId, 'result.reopened', $result->id, ['reason' => $reason]);
        return $result;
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

    private function log(int $userId, string $action, int $resultId, array $meta): void
    {
        ActivityLog::create([
            'user_id' => $userId > 0 ? $userId : null,
            'action' => $action,
            'subject_type' => Result::class,
            'subject_id' => $resultId,
            'meta' => $meta,
        ]);
    }
}
