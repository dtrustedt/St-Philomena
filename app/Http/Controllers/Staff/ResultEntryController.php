<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Result;
use App\Services\Academic\ResultWorkflowService;
use Illuminate\Http\Request;

class ResultEntryController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return view('portal.staff.result_entry', compact('courses'));
    }

    public function store(Request $request, ResultWorkflowService $service)
    {
        $data = $request->validate([
            'result_id' => ['required', 'integer'],
            'ca_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'exam_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'submit' => ['nullable', 'boolean'],
        ]);

        $result = Result::findOrFail($data['result_id']);
        abort_if($result->is_locked, 422, 'Published result is locked.');

        $service->saveDraft($result, $data, (int) auth()->id());

        if ((bool) ($data['submit'] ?? false)) {
            $service->submitForReview($result);
        }

        return back()->with('success', 'Result saved.');
    }
}
