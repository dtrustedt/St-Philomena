<?php

namespace App\Services\Payments;

use App\Models\FeeStructure;
use App\Models\Invoice;
use App\Models\Student;

class TuitionBillingService
{
    public function generateTermInvoice(Student $student, int $sessionId, int $termId, int $yearOfStudy): Invoice
    {
        $lineItems = FeeStructure::query()
            ->where('programme_id', $student->programme_id)
            ->where('session_id', $sessionId)
            ->where('term_id', $termId)
            ->where('year_of_study', $yearOfStudy)
            ->where('track_type', $student->track_type)
            ->get();

        $amount = (float) $lineItems->sum('amount');

        return Invoice::create([
            'user_id' => $student->user_id,
            'student_id' => $student->id,
            'session_id' => $sessionId,
            'term_id' => $termId,
            'year_of_study' => $yearOfStudy,
            'track_type' => $student->track_type,
            'invoice_number' => sprintf('INV-TUI-%d-%d-%d', $student->id, $sessionId, $termId),
            'fee_category' => 'tuition',
            'amount' => $amount,
            'balance' => $amount,
            'status' => 'unpaid',
        ]);
    }

    public function statementTotals(Student $student): array
    {
        $invoices = Invoice::where('student_id', $student->id);
        return [
            'billed' => (float) $invoices->sum('amount'),
            'outstanding' => (float) $invoices->sum('balance'),
        ];
    }
}
