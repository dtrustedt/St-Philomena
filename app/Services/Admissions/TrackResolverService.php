<?php

namespace App\Services\Admissions;

use App\Models\Application;

class TrackResolverService
{
    public function resolve(Application $application, bool $advancedApproved): array
    {
        $prior = $application->applicant?->prior_qualification_type ?? 'none';
        $isEligible = $this->isEligibleForAdvanced($application->programme_id, $prior);
        $isAdvanced = $advancedApproved && $application->application_path === 'prior_qualification' && $isEligible;

        return [
            'approved_track' => $isAdvanced ? 'advanced' : 'standard',
            'entry_year' => $isAdvanced ? 3 : 1,
            'entry_term' => 1,
            'exempted_terms_count' => $isAdvanced ? 6 : 0,
            'expected_graduation_session' => $isAdvanced ? '2-year completion track' : '4-year completion track',
        ];
    }

    public function isEligibleForAdvanced(int $programmeId, string $priorQualification): bool
    {
        return ($programmeId === 2 && $priorQualification === 'midwifery_completed')
            || ($programmeId === 1 && $priorQualification === 'nursing_completed');
    }
}
