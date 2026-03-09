<?php

use App\Models\Application;
use App\Services\Admissions\TrackResolverService;

it('resolves advanced track with exemptions', function () {
    $application = new Application(['application_path' => 'prior_qualification']);
    $track = (new TrackResolverService())->resolve($application, true);

    expect($track['approved_track'])->toBe('advanced')
        ->and($track['entry_year'])->toBe(3)
        ->and($track['exempted_terms_count'])->toBe(6);
});
