<?php

namespace App\Services\Admissions;

use App\Models\Application;
use App\Models\Student;

class ApplicantConversionService
{
    public function convert(Application $application): Student
    {
        return Student::updateOrCreate(
            ['application_id' => $application->id],
            [
                'user_id' => $application->user_id,
                'programme_id' => $application->programme_id,
                'session_id' => $application->session_id,
                'matric_number' => $this->matricNumber($application->session_id),
                'status' => 'active',
            ]
        );
    }

    private function matricNumber(int $sessionId): string
    {
        return sprintf('SPCH/%d/%05d', $sessionId, random_int(1, 99999));
    }
}
