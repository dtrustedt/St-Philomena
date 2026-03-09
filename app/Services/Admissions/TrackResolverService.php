<?php

namespace App\Services\Admissions;

use App\Models\Application;

class TrackResolverService
{
    public function resolve(Application $application, bool $advancedApproved): array
    {
        $isAdvanced = $advancedApproved && $application->application_path === 'prior_qualification';
        $entryYear = $isAdvanced ? 3 : 1;
        $entryTerm = 1;
        $exemptedTerms = $isAdvanced ? 6 : 0;

        return [
            'approved_track' => $isAdvanced ? 'advanced' : 'standard',
            'entry_year' => $entryYear,
            'entry_term' => $entryTerm,
            'exempted_terms_count' => $exemptedTerms,
        ];
    }
}
