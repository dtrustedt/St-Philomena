<?php

namespace App\Services\Reporting;

use App\Models\Invoice;
use App\Models\Payment;

class FinanceReportService
{
    public function summary(): array
    {
        return [
            'revenue' => Payment::sum('amount'),
            'debtors' => Invoice::where('balance', '>', 0)->count(),
            'outstanding' => Invoice::where('balance', '>', 0)->sum('balance'),
        ];
    }
}
