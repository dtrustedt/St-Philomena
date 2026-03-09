<?php

use App\Models\Application;
use App\Services\Admissions\ApplicantConversionService;

it('converts applicant application to student with track details', function () {
    $service = new ApplicantConversionService();
    $application = new Application(['id' => 9, 'user_id' => 1, 'programme_id' => 1, 'session_id' => 1]);
    $student = $service->convert($application, ['approved_track' => 'advanced', 'entry_year' => 3, 'entry_term' => 1]);
    expect($student)->not()->toBeNull();
});
