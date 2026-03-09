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
        abort_unless(in_array(auth()->user()?->role, ['hod', 'exam_officer', 'registrar', 'principal', 'super_admin'], true), 403);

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

        $allowedByRole = match ($data['stage']) {
            'hod' => in_array(auth()->user()?->role, ['hod', 'super_admin'], true),
            'exam_officer' => in_array(auth()->user()?->role, ['exam_officer', 'super_admin'], true),
            'registrar' => in_array(auth()->user()?->role, ['registrar', 'principal', 'super_admin'], true),
            default => false,
        };
        abort_unless($allowedByRole, 403, 'You are not permitted for this approval stage.');

        $service->approve($result, (int) auth()->id(), $data['stage'], $data['status'], $data['comment'] ?? null);

        return back()->with('success', 'Review action logged.');
    }

    public function reopen(Request $request, Result $result, ResultWorkflowService $service)
    {
        abort_unless(in_array(auth()->user()?->role, ['registrar', 'principal', 'super_admin'], true), 403);
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:1000']]);

        $service->reopen($result, (int) auth()->id(), $data['reason'] ?? '');

        return back()->with('success', 'Published result reopened for correction.');
    }
}
