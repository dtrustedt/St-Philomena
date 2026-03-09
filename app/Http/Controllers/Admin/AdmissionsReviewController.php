<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Services\Admissions\ApplicantConversionService;
use App\Services\Admissions\TrackResolverService;
use Illuminate\Http\Request;

class AdmissionsReviewController extends Controller
{
    public function index()
    {
        $admissions = Admission::with('application.applicant')->latest()->paginate(30);
        return view('admin.dashboard.admissions', compact('admissions'));
    }

    public function updateStatus(Request $request, Admission $admission, ApplicantConversionService $converter, TrackResolverService $trackResolver)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,shortlisted,rejected,awaiting_correction,interview,waitlisted,admitted'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'advanced_approved' => ['nullable', 'boolean'],
            'fallback_to_standard' => ['nullable', 'boolean'],
        ]);

        if ($data['status'] === 'admitted') {
            $track = $trackResolver->resolve($admission->application, (bool) ($data['advanced_approved'] ?? false));
            if (($data['fallback_to_standard'] ?? false) === true && ($data['advanced_approved'] ?? false) === false) {
                $track = [...$track, 'approved_track' => 'standard', 'entry_year' => 1, 'entry_term' => 1, 'exempted_terms_count' => 0];
            }
            $admission->update([...$data, ...$track]);
            $converter->convert($admission->application, $track);
        } else {
            $admission->update($data);
        }

        return back()->with('success', 'Admission status updated.');
    }
}
