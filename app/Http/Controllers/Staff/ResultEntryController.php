<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\Result;
use App\Services\Academic\ResultWorkflowService;
use Illuminate\Http\Request;

class ResultEntryController extends Controller
{
    public function index()
    {
        abort_unless(in_array(auth()->user()?->role, ['lecturer', 'tutor', 'hod'], true), 403);

        $assignedCourseIds = CourseAssignment::where('staff_id', auth()->id())->pluck('course_id');
        $courses = Course::whereIn('id', $assignedCourseIds)->latest()->get();

        return view('portal.staff.result_entry', compact('courses'));
    }

    public function store(Request $request, ResultWorkflowService $service)
    {
        abort_unless(in_array(auth()->user()?->role, ['lecturer', 'tutor', 'hod'], true), 403);

        $data = $request->validate([
            'result_id' => ['required', 'integer'],
            'ca_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'exam_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'submit' => ['nullable', 'boolean'],
        ]);

        $result = Result::findOrFail($data['result_id']);
        abort_if($result->is_locked, 422, 'Published result is locked.');

        $isAssigned = CourseAssignment::where('staff_id', auth()->id())
            ->where('course_id', $result->course_id)
            ->exists();
        abort_unless($isAssigned, 403, 'You can only enter results for assigned courses.');

        $service->saveDraft($result, $data, (int) auth()->id());

        if ((bool) ($data['submit'] ?? false)) {
            $service->submitForReview($result);
        }

        return back()->with('success', 'Result saved.');
    }
}
