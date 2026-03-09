<?php

use App\Services\Clinical\CompetencyService;

it('calculates competency completion percent', function () {
    $service = new CompetencyService();
    expect($service->completionPercent(6, 8))->toBe(75.0);
});
