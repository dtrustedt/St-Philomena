<?php

use App\Services\Academic\GpaService;

it('calculates gpa correctly', function () {
    $service = new GpaService();
    $gpa = $service->calculate([
        ['point' => 4, 'unit' => 3],
        ['point' => 3, 'unit' => 2],
    ]);

    expect($gpa)->toBe(3.6);
});
