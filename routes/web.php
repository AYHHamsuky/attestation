<?php

use App\Http\Controllers\AdminAttestationController;
use App\Http\Controllers\AttestationController;
use App\Http\Controllers\AttestationTemplateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExecutiveBiController;
use App\Http\Controllers\HodApprovalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserRoleController;
use App\Models\Department;
use Illuminate\Support\Facades\Route;

// Public Routes (Users - No Authentication Required)
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/executive/login', [ExecutiveBiController::class, 'login'])->name('executive.login');

// Employee Routes (Attestation Submission)
Route::middleware(['auth', 'verified', 'role:employee'])->group(function () {
    Route::get('attestations', function () {
        return view('attestations.form');
    })->name('attestations.index');

    // Keep legacy routes for backward compatibility
    Route::get('attestations/{department:slug}/create', function (Department $department) {
        return redirect()->route('attestations.index');
    })->name('attestations.create');

    Route::post('attestations/{department:slug}', [AttestationController::class, 'store'])->name('attestations.store');

    Route::get('attestations/success', function () {
        return view('attestations.success');
    })->name('attestations.success');
});

// Admin/QHSE Routes (Manage Attestations and Templates)
Route::middleware(['auth', 'verified', 'role:admin,qhse'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('attestations', [AdminAttestationController::class, 'index'])->name('attestations');
    Route::get('attestations/create', [AdminAttestationController::class, 'create'])->name('attestations.create');
    Route::post('attestations', [AdminAttestationController::class, 'store'])->name('attestations.store');
    Route::get('attestations/{attestation}/edit', [AdminAttestationController::class, 'edit'])->name('attestations.edit');
    Route::put('attestations/{attestation}', [AdminAttestationController::class, 'update'])->name('attestations.update');
    Route::delete('attestations/{attestation}', [AdminAttestationController::class, 'destroy'])->name('attestations.destroy');

    // Attestation Templates Management
    Route::resource('attestation-templates', AttestationTemplateController::class)
        ->names('attestation-templates');
});

// Super Admin Routes (User Role Management)
Route::middleware(['auth', 'verified', 'role:superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users', [UserRoleController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserRoleController::class, 'create'])->name('users.create');
    Route::post('users', [UserRoleController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [UserRoleController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserRoleController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserRoleController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'verified', 'role:admin,qhse,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');
});

// Protected Routes (Auth Required)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:admin,qhse,superadmin'])
    ->prefix('executive')
    ->name('executive.')
    ->group(function () {
        Route::get('dashboard', [ExecutiveBiController::class, 'dashboard'])->name('dashboard');
        Route::get('forecasting', [ExecutiveBiController::class, 'forecasting'])->name('forecasting');
        Route::get('forecasting/drill-down', [ExecutiveBiController::class, 'forecastDrillDown'])->name('forecast-drill-down');
        Route::get('analytics', [ExecutiveBiController::class, 'analytics'])->name('analytics');
        Route::get('governance', [ExecutiveBiController::class, 'governance'])->name('governance');
    });

// HOD Routes (Head of Department)
Route::middleware(['auth', 'verified', 'role:hod'])->prefix('hod')->name('hod.')->group(function () {
    Route::get('approvals', [HodApprovalController::class, 'index'])->name('approvals.index');
    Route::get('approvals/{attestation}', [HodApprovalController::class, 'show'])->name('approvals.show');
    Route::get('approvals/{attestation}/edit', [HodApprovalController::class, 'edit'])->name('approvals.edit');
    Route::put('approvals/{attestation}', [HodApprovalController::class, 'update'])->name('approvals.update');
    Route::post('approvals/{attestation}/approve', [HodApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('approvals/{attestation}/reject', [HodApprovalController::class, 'reject'])->name('approvals.reject');
});

require __DIR__.'/settings.php';
