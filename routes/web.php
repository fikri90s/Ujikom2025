<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\Admin\KotaController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;

// Home & Public Routes
Route::get('/', [HomeController::class, 'welcome'])->name('home');
Route::get('/hotels', [HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotel/{id}', [HotelController::class, 'show'])->name('hotels.show');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.detail');
Route::get('/rooms/{id}/booking', [RoomController::class, 'bookingForm'])->name('rooms.booking.form');

// Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/rooms/booking', [RoomController::class, 'store'])->name('rooms.booking');
    Route::get('/payment/{bookingId}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{paymentId}/upload-proof', [PaymentController::class, 'uploadProof'])->name('payment.upload-proof');
    Route::get('/payment/{paymentId}/invoice', [PaymentController::class, 'invoice'])->name('payment.invoice');
    Route::get('/payment/{paymentId}/view-invoice', [PaymentController::class, 'viewInvoice'])->name('payment.view-invoice');

    // SIMULASI TRANSFER ROUTES - YANG BARU DITAMBAHIN
    Route::get('/simulasi-transfer/{id}', [PaymentController::class, 'showSimulasiTransfer'])->name('simulasi-transfer');
    Route::post('/simulasi-transfer/{id}/process', [PaymentController::class, 'processSimulasiTransfer'])->name('simulasi-transfer.process');

    // Advanced Booking Routes
    Route::get('/booking/{kamarId}', [App\Http\Controllers\AdvancedBookingController::class, 'showBookingForm'])->name('booking.advanced.form');
    Route::post('/booking/check-availability', [App\Http\Controllers\AdvancedBookingController::class, 'checkAvailability'])->name('booking.check-availability');
    Route::post('/booking/store', [App\Http\Controllers\AdvancedBookingController::class, 'store'])->name('booking.advanced.store');
    Route::get('/booking/{bookingId}/payment', [App\Http\Controllers\AdvancedBookingController::class, 'showPayment'])->name('booking.payment');
    Route::post('/booking/payment/{paymentId}/upload', [App\Http\Controllers\AdvancedBookingController::class, 'uploadPaymentProof'])->name('booking.payment.upload');
    Route::get('/booking/history', [App\Http\Controllers\AdvancedBookingController::class, 'history'])->name('booking.history');
    Route::get('/booking/{bookingId}/detail', [App\Http\Controllers\AdvancedBookingController::class, 'show'])->name('booking.detail');
    Route::post('/booking/{bookingId}/cancel', [App\Http\Controllers\AdvancedBookingController::class, 'cancel'])->name('booking.cancel');
    Route::post('/booking/apply-discount', [App\Http\Controllers\AdvancedBookingController::class, 'applyDiscount'])->name('booking.apply-discount');
});

// Owner Routes
Route::middleware(['auth'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile-hotel', [OwnerController::class, 'profileHotel'])->name('profile-hotel');
    Route::put('/profile-hotel', [OwnerController::class, 'updateProfileHotel'])->name('profile-hotel.update');
    Route::get('/kamar', [OwnerController::class, 'kamar'])->name('kamar');
    Route::post('/kamar/store', [OwnerController::class, 'storeKamar'])->name('kamar.store');
    Route::get('/kamar/{id}/edit', [OwnerController::class, 'editKamar'])->name('kamar.edit');
    Route::put('/kamar/{id}', [OwnerController::class, 'updateKamar'])->name('kamar.update');
    Route::delete('/kamar/{id}', [OwnerController::class, 'deleteKamar'])->name('kamar.delete');
    Route::get('/riwayat', [OwnerController::class, 'riwayat'])->name('riwayat');
    Route::get('/kelola-kasir', [OwnerController::class, 'kelolaKasir'])->name('kelola-kasir');
    Route::get('/bookings', [OwnerController::class, 'bookings'])->name('bookings');
    Route::put('/bookings/{id}/confirm', [OwnerController::class, 'confirmBooking'])->name('bookings.confirm');
    Route::put('/bookings/{id}/cancel', [OwnerController::class, 'cancelBooking'])->name('bookings.cancel');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Kota Management
    Route::resource('kota', KotaController::class);
    Route::get('/get-hotels/{kotaId}', [KamarController::class, 'getHotelsByKota'])->name('get.hotels.by.kota');

    // Kamar Management
    Route::resource('kamar', KamarController::class);

    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users/store', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::put('/users/{id}/password', [AdminController::class, 'updateUserPassword'])->name('users.password');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});

// Cashier Routes
Route::middleware(['auth'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\CashierController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [App\Http\Controllers\CashierController::class, 'bookings'])->name('bookings');
    Route::get('/rooms', [App\Http\Controllers\CashierController::class, 'rooms'])->name('rooms');
    Route::patch('/rooms/{roomId}/status', [App\Http\Controllers\CashierController::class, 'updateRoomStatus'])->name('rooms.update-status');
    Route::get('/history', [App\Http\Controllers\CashierController::class, 'history'])->name('history');
    Route::get('/profile', [App\Http\Controllers\CashierController::class, 'profile'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\CashierController::class, 'updateProfile'])->name('profile.update');
    Route::get('/pending-payments', [App\Http\Controllers\CashierController::class, 'pendingPayments'])->name('pending-payments');
    Route::patch('/payments/{paymentId}/approve', [App\Http\Controllers\CashierController::class, 'approvePayment'])->name('payments.approve');
    Route::patch('/payments/{paymentId}/reject', [App\Http\Controllers\CashierController::class, 'rejectPayment'])->name('payments.reject');
    Route::get('/payment-history', [App\Http\Controllers\CashierController::class, 'paymentHistory'])->name('payment-history');
});



