<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminFacilityController;
use App\Http\Controllers\AdminFacilityCategoryController;
use App\Http\Controllers\CustomerFacilityController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\PelangganBookingController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\PelangganDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PaymentController;
use App\Models\Facility;
use Illuminate\Support\Facades\Route;

// ===============================================
// ROUTE PUBLIK - Sebelum Login
// ===============================================

Route::get('/', [App\Http\Controllers\HomepageController::class, 'index'])->name('home');

Route::get('/facilities', [CustomerFacilityController::class, 'index'])->name('facilities.index');
Route::get('/facilities/search', [CustomerFacilityController::class, 'search'])->name('facilities.search');
Route::get('/facilities/{facility}', [CustomerFacilityController::class, 'show'])->name('facilities.show');
Route::post('/facilities/check-availability', [CustomerFacilityController::class, 'checkAvailability'])->name('facilities.checkAvailability');
Route::post('/facilities/check-date-range', [CustomerFacilityController::class, 'checkDateRangeAvailability'])->name('facilities.checkDateRangeAvailability');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Midtrans Callback Routes (TANPA AUTH - Public)
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('midtrans.callback');
Route::post('/midtrans/notification', [PaymentController::class, 'handleNotification'])->name('midtrans.notification');

// ===============================================
// ROUTE YANG MEMERLUKAN AUTENTIKASI
// ===============================================

Route::middleware(['auth'])->group(function () {
    // Route Profile (untuk semua user)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // ===============================================
    // ROUTE ADMIN - Pengelolaan Fasilitas & Pemesanan
    // ===============================================
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Management Kategori Fasilitas
        Route::resource('categories', AdminFacilityCategoryController::class, [
            'names' => [
                'index' => 'admin.categories.index',
                'create' => 'admin.categories.create',
                'store' => 'admin.categories.store',
                'edit' => 'admin.categories.edit',
                'update' => 'admin.categories.update',
                'destroy' => 'admin.categories.destroy',
            ]
        ]);

        // Management Fasilitas Publik
        Route::resource('facilities', AdminFacilityController::class, [
            'names' => [
                'index' => 'admin.facility.index',
                'create' => 'admin.facility.create',
                'store' => 'admin.facility.store',
                'show' => 'admin.facility.show',
                'edit' => 'admin.facility.edit',
                'update' => 'admin.facility.update',
                'destroy' => 'admin.facility.destroy',
            ]
        ]);

        // Management Pemesanan Fasilitas
        Route::resource('bookings', AdminBookingController::class, [
            'names' => [
                'index' => 'admin.bookings.index',
                'create' => 'admin.bookings.create',
                'store' => 'admin.bookings.store',
                'show' => 'admin.bookings.show',
                'edit' => 'admin.bookings.edit',
                'update' => 'admin.bookings.update',
                'destroy' => 'admin.bookings.destroy',
            ]
        ]);

        // Custom routes for booking actions
        Route::post('bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('admin.bookings.approve');
        Route::post('bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('admin.bookings.reject');
        Route::post('bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('admin.bookings.cancel');
        Route::get('bookings/fix-total-harga', [AdminBookingController::class, 'fixTotalHarga'])->name('admin.bookings.fixTotalHarga');

        // Admin Profile Management
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
        Route::post('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('admin.password.update');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('admin.logout');
    });

    // ===============================================
    // ROUTE PELANGGAN / PENYEWA - Booking Fasilitas
    // ===============================================
    Route::middleware(['auth', 'role:customer'])->prefix('customer')->group(function () {
        Route::get('/dashboard', [PelangganDashboardController::class, 'dashboard'])->name('customer.dashboard');

        // Daftar & Detail Fasilitas untuk Pelanggan
        Route::get('/facilities', [CustomerFacilityController::class, 'index'])->name('customer.facilities.index');
        Route::get('/facilities/{facility}', [CustomerFacilityController::class, 'show'])->name('customer.facilities.show');

        // Management Pemesanan Fasilitas (Penyewa)
        Route::get('/bookings', [PelangganBookingController::class, 'index'])->name('booking.index');
        Route::get('/bookings/create', [PelangganBookingController::class, 'create'])->name('booking.create');
        Route::post('/bookings', [PelangganBookingController::class, 'store'])->name('booking.store');
        Route::get('/bookings/{booking}', [PelangganBookingController::class, 'show'])->name('booking.show');
        Route::get('/bookings/{booking}/edit', [PelangganBookingController::class, 'edit'])->name('booking.edit');
        Route::put('/bookings/{booking}', [PelangganBookingController::class, 'update'])->name('booking.update');
        Route::delete('/bookings/{booking}', [PelangganBookingController::class, 'destroy'])->name('booking.destroy');

        // Customer Profile Management
        Route::get('/profile', [ProfileController::class, 'edit'])->name('customer.profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('customer.profile.update');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('customer.logout');
    });

    // ===============================================
    // ROUTE PEMBAYARAN
    // ===============================================
    Route::post('/customer/payment', [PaymentController::class, 'pay'])->name('customer.payment');
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment/create', [PaymentController::class, 'createSnapToken'])->name('payment.create');
    Route::get('/test-midtrans', [PaymentController::class, 'testMidtrans'])->name('test.midtrans');
});

require __DIR__ . '/auth.php';
