<?php

use App\Services\Admissions\ApplicationNumberService;

it('generates application number', function () {
    $service = new ApplicationNumberService();
    expect($service->generate(1))->toContain('SPCH/APP/1');
});
