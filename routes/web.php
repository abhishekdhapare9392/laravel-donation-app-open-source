<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/organizations', \App\Livewire\Admin\OrganizationManager::class)->name('organizations');
    Route::get('/volunteers', \App\Livewire\Admin\VolunteerManager::class)->name('volunteers');
    Route::get('/reports', \App\Livewire\Admin\Reports::class)->name('reports');
});

Route::middleware(['auth', 'role:volunteer'])->prefix('volunteer')->name('volunteer.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Volunteer\Dashboard::class)->name('dashboard');
    Route::get('/donate', \App\Livewire\Volunteer\DonationWizard::class)->name('donate');
    Route::get('/history', \App\Livewire\Volunteer\DonationHistory::class)->name('history');
});

// Receipt route (accessible by both admin and volunteer)
Route::middleware(['auth'])->group(function () {
    Route::get('/receipt/{id}', [\App\Http\Controllers\ReceiptController::class, 'show'])->name('receipt.show');
});

require __DIR__ . '/auth.php';
