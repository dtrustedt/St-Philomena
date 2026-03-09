<?php

namespace App\Services\Clinical;

class CompetencyService
{
    public function completionPercent(int $completed, int $required): float
    {
        if ($required <= 0) {
            return 0;
        }

        return round(($completed / $required) * 100, 2);
    }
}
