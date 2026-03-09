<?php

namespace App\Services\Payments;

use App\Models\FeeStructure;
use App\Models\Invoice;
use App\Models\Student;
use App\Services\Academic\ProgrammeProgressionService;

class TuitionBillingService
{
    public function __construct(private readonly ProgrammeProgressionService $progressionService)
    {
    }

    public function generateTermInvoice(Student $student, int $sessionId, int $termId, int $yearOfStudy): Invoice
    {
        $termIndex = (($yearOfStudy - 1) * 3) + $termId;
        if (! $this->progressionService->canBillTerm($student->track_type, $termIndex)) {
            throw new \InvalidArgumentException('Term is outside billing window for student track.');
        }

        $existing = Invoice::where('student_id', $student->id)
            ->where('session_id', $sessionId)
            ->where('term_id', $termId)
            ->where('year_of_study', $yearOfStudy)
            ->where('fee_category', 'tuition')
            ->first();

        if ($existing) {
            return $existing;
        }

        $lineItems = FeeStructure::query()
            ->where('programme_id', $student->programme_id)
            ->where('session_id', $sessionId)
            ->where('term_id', $termId)
            ->where('year_of_study', $yearOfStudy)
            ->where('track_type', $student->track_type)
            ->get();

        $amount = (float) $lineItems->sum('amount');
        if ($amount <= 0) {
            throw new \RuntimeException('No fee structure found for selected term billing setup.');
        }

        return Invoice::create([
            'user_id' => $student->user_id,
            'student_id' => $student->id,
            'session_id' => $sessionId,
            'term_id' => $termId,
            'year_of_study' => $yearOfStudy,
            'track_type' => $student->track_type,
            'invoice_number' => sprintf('INV-TUI-%d-%d-%d-%04d', $student->id, $sessionId, $termId, random_int(1, 9999)),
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
