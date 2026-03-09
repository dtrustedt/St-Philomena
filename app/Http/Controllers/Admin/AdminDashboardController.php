<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_applicants' => Application::count(),
            'admitted' => Application::where('status', 'admitted')->count(),
            'students' => Student::count(),
            'payments_today' => Payment::whereDate('paid_at', now()->toDateString())->sum('amount'),
            'outstanding' => Invoice::where('balance', '>', 0)->sum('balance'),
        ];

        return view('admin.dashboard.index', compact('stats'));
    }
}
