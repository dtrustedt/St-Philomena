<?php

use App\Models\Application;
use App\Services\Admissions\ApplicantConversionService;

it('converts applicant application to student', function () {
    $service = new ApplicantConversionService();
    $application = new Application(['id' => 9, 'user_id' => 1, 'programme_id' => 1, 'session_id' => 1]);
    $student = $service->convert($application);
    expect($student)->not()->toBeNull();
});
