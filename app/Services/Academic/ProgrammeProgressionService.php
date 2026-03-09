<?php

namespace App\Services\Academic;

class ProgrammeProgressionService
{
    public function totalTerms(string $trackType, int $full = 12, int $advanced = 6): int
    {
        return $trackType === 'advanced' ? $advanced : $full;
    }

    public function canBillTerm(string $trackType, int $termIndex): bool
    {
        $max = $this->totalTerms($trackType);
        $min = $trackType === 'advanced' ? 7 : 1;

        return $termIndex >= $min && $termIndex <= ($min + $max - 1);
    }
}
