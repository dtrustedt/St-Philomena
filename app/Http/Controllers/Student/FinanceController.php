<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\Payments\TuitionBillingService;

class FinanceController extends Controller
{
    public function index(TuitionBillingService $billingService)
    {
        $student = auth()->user()->student;
        $invoices = Invoice::where('student_id', $student?->id)->latest()->get();
        $statement = $student ? $billingService->statementTotals($student) : ['billed' => 0, 'outstanding' => 0];

        return view('portal.student.finance', compact('invoices', 'statement', 'student'));
    }
}
