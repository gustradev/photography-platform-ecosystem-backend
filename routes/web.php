<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\VerifyWhatsAppController;
use App\Http\Controllers\Partner\DashboardController;
use App\Http\Controllers\Partner\InboxController;
use App\Http\Controllers\Partner\EarningsController;
use App\Http\Controllers\Partner\CalendarController;
use App\Http\Controllers\Partner\PackageController;
use App\Http\Controllers\Partner\CoverageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\EscrowController as AdminEscrowController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Routes
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('/partners', function () {
    return Inertia::render('Partners/Index');
})->name('partners.index');

Route::get('/packages', function () {
    return Inertia::render('Packages/Index');
})->name('packages.index');

// Auth Routes
Route::get('verify-whatsapp', [VerifyWhatsAppController::class, 'create'])
    ->name('verify-whatsapp.show');
Route::post('verify-whatsapp', [VerifyWhatsAppController::class, 'store'])
    ->name('verify-whatsapp.store');

// Client Routes
Route::middleware(['auth', 'verified', 'is_client'])->prefix('dashboard/client')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Client/Dashboard');
    })->name('client.dashboard');
    Route::get('/bookings', function () {
        return Inertia::render('Client/Bookings');
    })->name('client.bookings');
});

// Partner Routes
Route::middleware(['auth', 'verified', 'is_photographer'])->prefix('dashboard/partner')->group(function () {
    Route::get('/inbox', InboxController::class)->name('partner.inbox');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('partner.calendar');
    Route::post('/calendar', [CalendarController::class, 'store']);
    Route::get('/packages', [PackageController::class, 'index'])->name('partner.packages.index');
    Route::get('/packages/create', [PackageController::class, 'create'])->name('partner.packages.create');
    Route::post('/packages', [PackageController::class, 'store']);
    Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('partner.packages.edit');
    Route::put('/packages/{package}', [PackageController::class, 'update']);
    Route::delete('/packages/{package}', [PackageController::class, 'destroy']);
    Route::get('/earnings', EarningsController::class)->name('partner.earnings');
});

// Admin Routes
Route::middleware(['auth', 'verified', 'is_admin'])->prefix('dashboard/admin')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('admin.dashboard');
    Route::get('/partners', [AdminPartnerController::class, 'index'])->name('admin.partners.index');
    Route::get('/partners/{partner}', [AdminPartnerController::class, 'show'])->name('admin.partners.show');
    Route::post('/partners/{partner}/verify', [AdminPartnerController::class, 'verify'])->name('admin.partners.verify');
    Route::post('/partners/{partner}/reject', [AdminPartnerController::class, 'reject'])->name('admin.partners.reject');
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('admin.bookings.show');
    Route::post('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('admin.bookings.cancel');
    Route::get('/escrows', [AdminEscrowController::class, 'index'])->name('admin.escrows.index');
    Route::get('/escrows/{escrow}', [AdminEscrowController::class, 'show'])->name('admin.escrows.show');
    Route::post('/escrows/{escrow}/release', [AdminEscrowController::class, 'release'])->name('admin.escrows.release');
    Route::post('/escrows/{escrow}/refund', [AdminEscrowController::class, 'refund'])->name('admin.escrows.refund');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';