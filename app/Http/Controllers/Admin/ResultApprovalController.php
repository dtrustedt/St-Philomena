<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Services\Academic\ResultWorkflowService;
use Illuminate\Http\Request;

class ResultApprovalController extends Controller
{
    public function index()
    {
        $results = Result::latest()->paginate(30);
        return view('admin.dashboard.results', compact('results'));
    }

    public function review(Request $request, Result $result, ResultWorkflowService $service)
    {
        $data = $request->validate([
            'stage' => ['required', 'in:hod,exam_officer,registrar'],
            'status' => ['required', 'in:approved,rejected'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $service->approve($result, (int) auth()->id(), $data['stage'], $data['status'], $data['comment'] ?? null);

        return back()->with('success', 'Review action logged.');
    }
}
