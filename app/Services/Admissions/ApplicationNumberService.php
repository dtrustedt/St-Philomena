<?php

namespace App\Services\Admissions;

class ApplicationNumberService
{
    public function generate(int $sessionId): string
    {
        $year = date('Y');
        $random = str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);

        return "SPCH/APP/{$sessionId}/{$year}/{$random}";
    }
}
