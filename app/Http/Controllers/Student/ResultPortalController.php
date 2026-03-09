<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Result;

class ResultPortalController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;
        $results = Result::where('student_id', $student?->id)
            ->where('status', 'published')
            ->orderByDesc('id')
            ->get();

        return view('portal.student.result_portal', compact('results', 'student'));
    }
}
