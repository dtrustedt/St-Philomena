<?php

namespace App\Services\Academic;

class GpaService
{
    public function calculate(array $entries): float
    {
        $weighted = 0;
        $units = 0;

        foreach ($entries as $entry) {
            $weighted += $entry['point'] * $entry['unit'];
            $units += $entry['unit'];
        }

        return $units === 0 ? 0.0 : round($weighted / $units, 2);
    }
}
