<?php

use App\Http\Controllers\Admin\AgencyApprovalController;
use App\Http\Controllers\Admin\AgencyManagementController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AgencyRegistrationController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicEmergencyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public live situation map & alerts
Route::get('/map', [MapController::class, 'index'])->name('map.index');
Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');

Route::middleware(['auth', 'agency_approved'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('super_admin')) {
            return redirect()->route('admin.reports.index');
        }
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge'])->name('alerts.acknowledge');

    // Agency Resource Management (Livewire)
    Route::get('/resources', fn () => view('resources.index'))
        ->middleware('role:super_admin|agency_admin')
        ->name('resources.index');

    // Secure Messaging (Livewire)
    Route::get('/chat', fn () => view('chat.index'))
        ->middleware('role:super_admin|agency_admin')
        ->name('chat.index');
    Route::get('/chat/{agency}', fn (\App\Models\Agency $agency) => view('chat.index', compact('agency')))
        ->middleware('role:super_admin|agency_admin')
        ->name('chat.with');

    Route::middleware('role:super_admin')->group(function () {
        Route::get('/alerts/create', [AlertController::class, 'create'])->name('alerts.create');
        Route::post('/alerts', [AlertController::class, 'store'])->name('alerts.store');
        Route::patch('/alerts/{alert}/deactivate', [AlertController::class, 'deactivate'])->name('alerts.deactivate');
    });
});

// Agency Registration Flow (Publicly accessible form)
Route::get('/register-agency', [AgencyRegistrationController::class, 'create'])
    ->name('agency.register');
Route::post('/register-agency', [AgencyRegistrationController::class, 'store'])
    ->name('agency.register.store');

// Super Admin Routes
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/agencies', [AgencyApprovalController::class, 'index'])->name('agencies.index');
    Route::post('/agencies/{agency}/approve', [AgencyApprovalController::class, 'approve'])->name('agencies.approve');
    Route::post('/agencies/{agency}/reject', [AgencyApprovalController::class, 'reject'])->name('agencies.reject');

    // Reports & Dashboard
    Route::get('/reports',        [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/csv',    [ReportController::class, 'exportCsv'])->name('reports.csv');

    // Management
    Route::get('/management/agencies', [AgencyManagementController::class, 'index'])->name('management.agencies');
    Route::patch('/management/agencies/{agency}', [AgencyManagementController::class, 'update'])->name('management.agencies.update');
    Route::delete('/management/agencies/{agency}', [AgencyManagementController::class, 'destroy'])->name('management.agencies.destroy');
});

// Public Emergency Reporting
Route::get('/report-emergency', [PublicEmergencyController::class, 'create'])->name('emergency.report');
Route::post('/report-emergency', [PublicEmergencyController::class, 'store'])
    ->middleware('throttle:3,1')  // max 3 submissions per minute
    ->name('emergency.store');

require __DIR__.'/auth.php';
