<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Result;
use App\Models\StudentCompetency;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;
        $publishedResults = Result::where('student_id', $student?->id)->where('status', 'published')->count();
        $outstanding = Invoice::where('student_id', $student?->id)->sum('balance');
        return view('portal.student.dashboard', compact('student', 'publishedResults', 'outstanding'));
    }

    public function results()
    {
        $results = Result::where('student_id', auth()->user()->student?->id)->with('course')->get();
        return view('portal.student.results', compact('results'));
    }

    public function fees()
    {
        $invoices = Invoice::where('student_id', auth()->user()->student?->id)->latest()->get();
        return view('portal.student.fees', compact('invoices'));
    }

    public function clinical()
    {
        $competencies = StudentCompetency::where('student_id', auth()->user()->student?->id)->with('competency')->get();
        return view('portal.student.clinical', compact('competencies'));
    }
}
