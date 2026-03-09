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
        $result->update(['status' => 'submitted']);
        return $result;
    }

    public function approve(Result $result, int $userId, string $stage, string $status, ?string $comment = null): void
    {
        ResultApproval::create([
            'result_id' => $result->id,
            'reviewed_by' => $userId,
            'stage' => $stage,
            'status' => $status,
            'comment' => $comment,
        ]);

        if ($stage === 'registrar' && $status === 'approved') {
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
}
