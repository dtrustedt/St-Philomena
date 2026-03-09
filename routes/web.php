<?php

use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Applicant\ApplicationController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\FinanceController as StudentFinanceController;
use App\Http\Controllers\Student\ResultPortalController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Staff\ResultEntryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\AdmissionsReviewController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\ResultApprovalController;
use App\Http\Controllers\Admin\TuitionSetupController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/hospital', [PageController::class, 'hospital']);
Route::get('/school-of-midwifery', [PageController::class, 'midwifery']);
Route::get('/college-of-nursing-sciences', [PageController::class, 'nursing']);
Route::get('/admissions', [PageController::class, 'admissions']);
Route::get('/news', [PageController::class, 'news']);
Route::get('/contact', [PageController::class, 'contact']);

Route::prefix('portal/applicant')->middleware(['auth'])->group(function (): void {
    Route::get('/', [ApplicationController::class, 'dashboard']);
    Route::get('/apply', [ApplicationController::class, 'create']);
    Route::post('/apply', [ApplicationController::class, 'store']);
    Route::get('/status', [ApplicationController::class, 'status']);
    Route::get('/acknowledgement/{application}', [ApplicationController::class, 'acknowledgement']);
});

Route::prefix('portal/student')->middleware(['auth'])->group(function (): void {
    Route::get('/', [StudentDashboardController::class, 'index']);
    Route::get('/results', [StudentDashboardController::class, 'results']);
    Route::get('/results/published', [ResultPortalController::class, 'index']);
    Route::get('/fees', [StudentDashboardController::class, 'fees']);
    Route::get('/finance', [StudentFinanceController::class, 'index']);
    Route::get('/clinical-logbook', [StudentDashboardController::class, 'clinical']);
});

Route::prefix('portal/staff')->middleware(['auth'])->group(function (): void {
    Route::get('/', [StaffDashboardController::class, 'index']);
    Route::get('/results', [ResultEntryController::class, 'index']);
    Route::post('/results', [ResultEntryController::class, 'store']);
});

Route::prefix('portal/parent')->middleware(['auth'])->group(function (): void {
    Route::view('/', 'portal.parent.index');
});

Route::prefix('admin')->middleware(['auth'])->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index']);
    Route::get('/cms/pages', [CmsController::class, 'index']);
    Route::post('/cms/pages', [CmsController::class, 'store']);
    Route::get('/admissions/review', [AdmissionsReviewController::class, 'index']);
    Route::post('/admissions/{admission}/status', [AdmissionsReviewController::class, 'updateStatus']);
    Route::get('/finance/reports', [FinanceController::class, 'reports']);
    Route::get('/finance/tuition-setup', [TuitionSetupController::class, 'index']);
    Route::post('/finance/tuition-setup', [TuitionSetupController::class, 'store']);
    Route::get('/results/approvals', [ResultApprovalController::class, 'index']);
    Route::post('/results/{result}/review', [ResultApprovalController::class, 'review']);
    Route::post('/results/{result}/reopen', [ResultApprovalController::class, 'reopen']);
});
