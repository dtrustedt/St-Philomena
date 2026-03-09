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
            'tuition_by_term' => Invoice::selectRaw('term_id, SUM(amount) as total')->where('fee_category', 'tuition')->groupBy('term_id')->pluck('total', 'term_id')->toArray(),
            'tuition_by_programme' => Invoice::selectRaw('student_id, SUM(amount) as total')->where('fee_category', 'tuition')->groupBy('student_id')->pluck('total', 'student_id')->toArray(),
        ];
    }
}
