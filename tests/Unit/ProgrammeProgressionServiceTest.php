<?php

use App\Services\Academic\ProgrammeProgressionService;

it('supports 12 terms for standard and 6 for advanced', function () {
    $service = new ProgrammeProgressionService();
    expect($service->totalTerms('standard'))->toBe(12)
        ->and($service->totalTerms('advanced'))->toBe(6);
});

it('allows billing only for advanced entry term range', function () {
    $service = new ProgrammeProgressionService();
    expect($service->canBillTerm('advanced', 6))->toBeFalse()
        ->and($service->canBillTerm('advanced', 7))->toBeTrue();
});
