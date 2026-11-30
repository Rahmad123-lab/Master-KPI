<?php

use Illuminate\Support\Facades\Route;

// General Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FirstLoginPasswordController;
use App\Http\Controllers\KpiPointRequestController;
use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\MonitoringKpiController;
use App\Http\Controllers\EmployeeKpiController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeeImportController;
use App\Http\Controllers\Admin\EmployeeCredentialController;
use App\Http\Controllers\Admin\EmployeePasswordController;
use App\Http\Controllers\Admin\KpiPeriodController;
use App\Http\Controllers\Admin\KpiPeriodParticipantController;
use App\Http\Controllers\Admin\KpiImportController;
use App\Http\Controllers\Admin\KpiIndicatorController;
use App\Http\Controllers\Admin\KpiAssessmentController;


/*
|--------------------------------------------------------------------------
| Root
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    if ($user->must_change_password) {
        return redirect()->route('first-password.edit');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('employee.dashboard');
})->name('home');


/*
|--------------------------------------------------------------------------
| First Login Password
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/first-login-password', [
        FirstLoginPasswordController::class,
        'edit',
    ])->name('first-password.edit');

    Route::put('/first-login-password', [
        FirstLoginPasswordController::class,
        'update',
    ])->name('first-password.update');

});


/*
|--------------------------------------------------------------------------
| Administrator
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            DashboardController::class,
            'index',
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Employee Management
        |--------------------------------------------------------------------------
        */

        // Employee List
        Route::get('/employees', [
            EmployeeController::class,
            'index',
        ])->name('employees.index');

        // Create Employee
        Route::get('/employees/create', [
            EmployeeController::class,
            'create',
        ])->name('employees.create');

        // Store Employee
        Route::post('/employees', [
            EmployeeController::class,
            'store',
        ])->name('employees.store');

        // Employee Excel Import
        Route::get('/employees/import', [
            EmployeeImportController::class,
            'index',
        ])->name('employees.import');

        Route::post('/employees/import/preview', [
            EmployeeImportController::class,
            'preview',
        ])->name('employees.import.preview');

        Route::post('/employees/import/process', [
            EmployeeImportController::class,
            'import',
        ])->name('employees.import.process');

        Route::post('/employees/import/cancel', [
            EmployeeImportController::class,
            'cancel',
        ])->name('employees.import.cancel');

        // Employee Credentials
        Route::get('/employees/credentials/{filename}', [
            EmployeeCredentialController::class,
            'download',
        ])->name('employees.credentials.download');

        // Edit Employee
        Route::get('/employees/{id}/edit', [
            EmployeeController::class,
            'edit',
        ])->whereNumber('id')
          ->name('employees.edit');

        // Update Employee
        Route::put('/employees/{id}', [
            EmployeeController::class,
            'update',
        ])->whereNumber('id')
          ->name('employees.update');

        // Reset Employee Password
        Route::post('/employees/{id}/reset-password', [
            EmployeePasswordController::class,
            'reset',
        ])->whereNumber('id')
          ->name('employees.reset-password');

        // Deactivate Employee
        Route::patch('/employees/{id}/deactivate', [
            EmployeeController::class,
            'deactivate',
        ])->whereNumber('id')
          ->name('employees.deactivate');

        // Employee Detail
        Route::get('/employees/{id}', [
            EmployeeController::class,
            'show',
        ])->whereNumber('id')
          ->name('employees.show');


        /*
        |--------------------------------------------------------------------------
        | KPI Indicator Management
        |--------------------------------------------------------------------------
        */

        Route::get('/kpi-indicators', [
            KpiIndicatorController::class,
            'index',
        ])->name('kpi-indicators.index');

        Route::get('/kpi-indicators/create', [
            KpiIndicatorController::class,
            'create',
        ])->name('kpi-indicators.create');

        Route::post('/kpi-indicators', [
            KpiIndicatorController::class,
            'store',
        ])->name('kpi-indicators.store');

        Route::get('/kpi-indicators/{id}/edit', [
            KpiIndicatorController::class,
            'edit',
        ])->whereNumber('id')
          ->name('kpi-indicators.edit');

        Route::put('/kpi-indicators/{id}', [
            KpiIndicatorController::class,
            'update',
        ])->whereNumber('id')
          ->name('kpi-indicators.update');

        Route::delete('/kpi-indicators/{id}', [
            KpiIndicatorController::class,
            'destroy',
        ])->whereNumber('id')
          ->name('kpi-indicators.destroy');


        /*
        |--------------------------------------------------------------------------
        | KPI Period Management
        |--------------------------------------------------------------------------
        */

        Route::get('/kpi-periods', [
            KpiPeriodController::class,
            'index',
        ])->name('kpi-periods.index');

        Route::post('/kpi-periods', [
            KpiPeriodController::class,
            'store',
        ])->name('kpi-periods.store');


        // KPI Period Participants
        Route::get('/kpi-periods/{periodId}/participants', [
            KpiPeriodParticipantController::class,
            'index',
        ])->whereNumber('periodId')
          ->name('kpi-periods.participants.index');

        Route::post('/kpi-periods/{periodId}/participants', [
            KpiPeriodParticipantController::class,
            'store',
        ])->whereNumber('periodId')
          ->name('kpi-periods.participants.store');

        Route::delete(
            '/kpi-periods/{periodId}/participants/{participantId}',
            [
                KpiPeriodParticipantController::class,
                'destroy',
            ]
        )->whereNumber('periodId')
         ->whereNumber('participantId')
         ->name('kpi-periods.participants.destroy');


        // KPI Excel Import
        Route::get('/kpi-periods/{periodId}/import', [
            KpiImportController::class,
            'index',
        ])->whereNumber('periodId')
          ->name('kpi-import.index');

        Route::post('/kpi-periods/{periodId}/import/preview', [
            KpiImportController::class,
            'preview',
        ])->whereNumber('periodId')
          ->name('kpi-import.preview');

        Route::post('/kpi-periods/{periodId}/import/process', [
            KpiImportController::class,
            'process',
        ])->whereNumber('periodId')
          ->name('kpi-import.process');

        Route::post('/kpi-periods/{periodId}/import/cancel', [
            KpiImportController::class,
            'cancel',
        ])->whereNumber('periodId')
          ->name('kpi-import.cancel');


        // Update KPI Period Status
        Route::patch('/kpi-periods/{id}/status', [
            KpiPeriodController::class,
            'updateStatus',
        ])->whereNumber('id')
          ->name('kpi-periods.update-status');
        // KPI Period Calculation Settings
        Route::put('/kpi-periods/{id}/settings', [
            KpiPeriodController::class,
            'updateSetting',
        ])->whereNumber('id')
        ->name('kpi-periods.settings.update');
        // KPI Period Detail
        Route::get('/kpi-periods/{id}', [
            KpiPeriodController::class,
            'show',
        ])->whereNumber('id')
          ->name('kpi-periods.show');


        /*
        |--------------------------------------------------------------------------
        | KPI Assessment Management - Admin
        |--------------------------------------------------------------------------
        */

        Route::get('/kpi-assessments', [
            KpiAssessmentController::class,
            'index',
        ])->name('kpi-assessments.index');

        Route::get('/kpi-assessments/{id}', [
            KpiAssessmentController::class,
            'show',
        ])->whereNumber('id')
          ->name('kpi-assessments.show');

    });


/*
|--------------------------------------------------------------------------
| Employee, Section Head, Deputy Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        // Employee Dashboard
        Route::get('/dashboard', [
            EmployeeDashboardController::class,
            'index',
        ])->name('dashboard');

        // My KPI Assessments
        Route::get('/kpi', [
            EmployeeKpiController::class,
            'index',
        ])->name('kpi.index');

        // KPI Assessment History
        Route::get('/kpi/history', [
            EmployeeKpiController::class,
            'history',
        ])->name('kpi.history');

        // KPI Assessment Detail
        Route::get('/kpi/{id}', [
            EmployeeKpiController::class,
            'show',
        ])->whereNumber('id')
          ->name('kpi.show');

    });


/*
|--------------------------------------------------------------------------
| KPI Monitoring
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:employee'])
    ->prefix('monitoring-kpi')
    ->name('monitoring-kpi.')
    ->group(function () {

        Route::get('/export', [
            MonitoringKpiController::class,
            'export',
        ])->name('export');

        Route::get('/', [
            MonitoringKpiController::class,
            'index',
        ])->name('index');

    });


/*
|--------------------------------------------------------------------------
| KPI Point Requests
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('kpi-point-requests')
    ->name('kpi-point-requests.')
    ->group(function () {

        // List and History
        Route::get('/', [
            KpiPointRequestController::class,
            'index',
        ])->name('index');

        // Create Form
        Route::get('/create', [
            KpiPointRequestController::class,
            'create',
        ])->name('create');

        // Store Request
        Route::post('/', [
            KpiPointRequestController::class,
            'store',
        ])->name('store');

        // Submit Request
        Route::post('/{id}/submit', [
            KpiPointRequestController::class,
            'submit',
        ])->whereNumber('id')
          ->name('submit');

        // Approve Request
        Route::post('/{id}/approve', [
            KpiPointRequestController::class,
            'approve',
        ])->whereNumber('id')
          ->name('approve');

        // Reject Request
        Route::post('/{id}/reject', [
            KpiPointRequestController::class,
            'reject',
        ])->whereNumber('id')
          ->name('reject');

        // Download Evidence
        Route::get('/{id}/evidences/{evidenceId}', [
            KpiPointRequestController::class,
            'downloadEvidence',
        ])->whereNumber('id')
          ->whereNumber('evidenceId')
          ->name('evidences.download');

        // Request Detail
        Route::get('/{id}', [
            KpiPointRequestController::class,
            'show',
        ])->whereNumber('id')
          ->name('show');

    });


/*
|--------------------------------------------------------------------------
| KPI Assessment - Section Head & Deputy Department Head
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('kpi-assessments')
    ->name('kpi-assessments.')
    ->group(function () {

        // Create Assessment Form - Section Head
        Route::get('/create', [
            KpiAssessmentController::class,
            'create',
        ])->name('create');

        // Store Assessment - Section Head
        Route::post('/', [
            KpiAssessmentController::class,
            'store',
        ])->name('store');

        // Assessment List
        Route::get('/', [
            KpiAssessmentController::class,
            'index',
        ])->name('index');

        // Assessment Detail
        Route::get('/{id}', [
            KpiAssessmentController::class,
            'show',
        ])->whereNumber('id')
          ->name('show');

        // Verification by Section Head
        Route::post('/{id}/verify', [
            KpiAssessmentController::class,
            'verify',
        ])->whereNumber('id')
          ->name('verify');

        // Return Assessment for Revision by Deputy
        Route::post('/{id}/return', [
            KpiAssessmentController::class,
            'returnForRevision',
        ])->whereNumber('id')
          ->name('return');

        // Publish Assessment by Deputy
        Route::post('/{id}/publish', [
            KpiAssessmentController::class,
            'publish',
        ])->whereNumber('id')
          ->name('publish');

    });


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
