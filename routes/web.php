<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Livewire\Admin\UserApproval;
//Today 11/11/2025
use App\Livewire\CompanyRegistration;
use App\Http\Controllers\CompanyController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authenticated routes - Basic access (pending users can see limited pages)
Route::middleware(['auth', 'verified'])->group(function () {
    // Redirect settings to profile
    Route::redirect('settings', 'settings/profile')->name('settings');
    // Maybe a "pending approval" page for users waiting
     Route::view('pending', 'membership.pending')
        ->middleware('pending.timeout') // <- add this
        ->name('membership.pending');
});

// Approved users only - Main application access
Route::middleware(['auth', 'verified', 'ensure.user.approved'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    
});

// Admin routes - Requires both approved status AND admin role
Route::middleware(['auth', 'verified', 'ensure.user.approved', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/user-approvals', UserApproval::class)->name('user-approvals');
    
    // Add other admin routes here
    // Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    // Route::get('/settings', AdminSettings::class)->name('settings');
});

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');


        ///same today 11/11/2025

Route::middleware(['auth', 'verified'])->group(function () {
    // Company Registration (with signed URL for security)
    Route::get('/company/register', CompanyRegistration::class)
        // ->middleware('signed') // Validates the signed URL
        ->name('company.register');
    
    // Company Pending Page
    Route::view('/company/pending', 'company.pending')
        ->name('company.pending');
});
        // });for today

Route::middleware(['auth', 'verified'])->group(function () {
    // Company Registration (for approved users without company)
    Route::get('/company/register', CompanyRegistration::class)
        // ->middleware('status:approved_user')
        ->name('company.register');
    
    // Company Pending Page
    Route::view('/company/pending', 'company.pending')
        ->name('company.pending');
});

// Admin Routes
Route::middleware(['auth', 'verified', 'ensure.user.approved', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/companies/{company}/approve', [CompanyController::class, 'approve'])->name('companies.approve');
    Route::post('/companies/{company}/reject', [CompanyController::class, 'reject'])->name('companies.reject');
});
