<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Application;
use App\Models\Programme;
use App\Services\Admissions\ApplicationNumberService;
use App\Services\Payments\InvoiceService;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function dashboard()
    {
        $applications = Application::where('user_id', auth()->id())->latest()->get();
        return view('portal.applicant.dashboard', compact('applications'));
    }

    public function create()
    {
        $programmes = Programme::active()->get();
        return view('portal.applicant.apply', compact('programmes'));
    }

    public function store(Request $request, ApplicationNumberService $numberService, InvoiceService $invoiceService)
    {
        $validated = $request->validate([
            'programme_id' => ['required', 'exists:programmes,id'],
            'session_id' => ['required', 'exists:sessions,id'],
            'surname' => ['required', 'string', 'max:120'],
            'first_name' => ['required', 'string', 'max:120'],
            'gender' => ['required', 'in:male,female'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $applicant = Applicant::firstOrCreate(
            ['user_id' => auth()->id()],
            ['email' => $validated['email'], 'phone' => $validated['phone'], 'surname' => $validated['surname'], 'first_name' => $validated['first_name']]
        );

        $application = Application::create([
            ...$validated,
            'applicant_id' => $applicant->id,
            'user_id' => auth()->id(),
            'application_number' => $numberService->generate($validated['session_id']),
            'status' => 'draft',
        ]);

        $invoiceService->generateApplicationInvoice($application);

        return redirect('/portal/applicant/status')->with('success', 'Application saved and invoice generated.');
    }

    public function status()
    {
        $applications = Application::where('user_id', auth()->id())->with('admission')->get();
        return view('portal.applicant.status', compact('applications'));
    }

    public function acknowledgement(Application $application)
    {
        abort_unless($application->user_id === auth()->id(), 403);
        return view('portal.applicant.acknowledgement', compact('application'));
    }
}
