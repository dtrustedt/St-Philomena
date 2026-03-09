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
            $application = $admission->application()->with('applicant')->first();
            $advancedRequested = (bool) ($data['advanced_approved'] ?? false);
            $track = $trackResolver->resolve($application, $advancedRequested);

            if ($advancedRequested && $track['approved_track'] !== 'advanced' && !($data['fallback_to_standard'] ?? false)) {
                return back()->withErrors(['advanced_approved' => 'Applicant is not eligible for advanced standing for this programme.']);
            }

            if (($data['fallback_to_standard'] ?? false) === true && $track['approved_track'] !== 'advanced') {
                $track = [...$track, 'approved_track' => 'standard', 'entry_year' => 1, 'entry_term' => 1, 'exempted_terms_count' => 0];
            }

            $admission->update([...$data, ...$track]);
            $converter->convert($application, $track);
        } else {
            $admission->update($data);
        }

        return back()->with('success', 'Admission status updated.');
    }
}
