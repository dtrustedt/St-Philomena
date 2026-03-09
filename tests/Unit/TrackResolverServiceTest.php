<?php

use App\Models\Applicant;
use App\Models\Application;
use App\Services\Admissions\TrackResolverService;

it('resolves advanced track with exemptions only for eligible cross-qualification', function () {
    $application = new Application(['application_path' => 'prior_qualification', 'programme_id' => 2]);
    $application->setRelation('applicant', new Applicant(['prior_qualification_type' => 'midwifery_completed']));

    $track = (new TrackResolverService())->resolve($application, true);

    expect($track['approved_track'])->toBe('advanced')
        ->and($track['entry_year'])->toBe(3)
        ->and($track['exempted_terms_count'])->toBe(6);
});

it('falls back to standard when prior qualification is not eligible', function () {
    $application = new Application(['application_path' => 'prior_qualification', 'programme_id' => 2]);
    $application->setRelation('applicant', new Applicant(['prior_qualification_type' => 'nursing_completed']));

    $track = (new TrackResolverService())->resolve($application, true);

    expect($track['approved_track'])->toBe('standard')
        ->and($track['entry_year'])->toBe(1);
});
