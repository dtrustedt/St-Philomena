<?php

use App\Services\Academic\ResultWorkflowService;

it('validates score bounds', function () {
    $service = new ResultWorkflowService();
    expect(fn () => $service->validateScores(['ca_score' => 101, 'exam_score' => 50]))
        ->toThrow(InvalidArgumentException::class);
});
