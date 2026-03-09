<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Reporting\FinanceReportService;

class FinanceController extends Controller
{
    public function reports(FinanceReportService $service)
    {
        $report = $service->summary();
        return view('admin.dashboard.finance', compact('report'));
    }
}
