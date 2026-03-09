<?php

namespace App\Services\Admissions;

use App\Models\Application;
use App\Models\Student;

class ApplicantConversionService
{
    public function convert(Application $application, array $trackData = []): Student
    {
        return Student::updateOrCreate(
            ['application_id' => $application->id],
            [
                'user_id' => $application->user_id,
                'programme_id' => $application->programme_id,
                'session_id' => $application->session_id,
                'matric_number' => $this->matricNumber($application->session_id),
                'status' => 'active',
                'track_type' => $trackData['approved_track'] ?? 'standard',
                'current_year' => $trackData['entry_year'] ?? 1,
                'current_term' => $trackData['entry_term'] ?? 1,
                'entry_term_index' => (($trackData['entry_year'] ?? 1) - 1) * 3 + ($trackData['entry_term'] ?? 1),
                'expected_graduation_session' => $trackData['expected_graduation_session'] ?? null,
            ]
        );
    }

    private function matricNumber(int $sessionId): string
    {
        return sprintf('SPCH/%d/%05d', $sessionId, random_int(1, 99999));
    }
}
