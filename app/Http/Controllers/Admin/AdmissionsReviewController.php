<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Services\Admissions\ApplicantConversionService;
use Illuminate\Http\Request;

class AdmissionsReviewController extends Controller
{
    public function index()
    {
        $admissions = Admission::with('application.applicant')->latest()->paginate(30);
        return view('admin.dashboard.admissions', compact('admissions'));
    }

    public function updateStatus(Request $request, Admission $admission, ApplicantConversionService $converter)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,shortlisted,rejected,awaiting_correction,interview,waitlisted,admitted'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $admission->update($data);

        if ($data['status'] === 'admitted') {
            $converter->convert($admission->application);
        }

        return back()->with('success', 'Admission status updated.');
    }
}
