<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Auth (guest only) ────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

// ─── Midtrans Webhook (tanpa auth) ───────────────────────────────────────────
Route::post('/midtrans/callback', [PaymentController::class, 'midtransCallback'])->name('midtrans.callback');

// ─── Authenticated routes ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Events (resource)
    Route::resource('events', EventController::class);

    // Bookings
    Route::get   ('/bookings',                   [BookingController::class, 'index'])  ->name('bookings.index');
    Route::get   ('/bookings/create',            [BookingController::class, 'create']) ->name('bookings.create');
    Route::post  ('/bookings',                   [BookingController::class, 'store'])  ->name('bookings.store');
    Route::get   ('/bookings/{booking}',         [BookingController::class, 'show'])   ->name('bookings.show');
    Route::get   ('/bookings/{booking}/ticket',  [BookingController::class, 'ticket']) ->name('bookings.ticket');
    Route::patch ('/bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::patch ('/bookings/{booking}/reject',  [BookingController::class, 'reject']) ->name('bookings.reject');
    Route::delete('/bookings/{booking}',         [BookingController::class, 'destroy'])->name('bookings.destroy');

    // Pembayaran
    Route::get ('/payments',                          [PaymentController::class, 'index'])         ->name('payments.index');
    Route::get ('/payments/{booking}',                [PaymentController::class, 'show'])          ->name('payments.show');
    Route::post('/payments/{booking}/choose',         [PaymentController::class, 'choose'])        ->name('payments.choose');
    Route::post('/payments/{booking}/upload-proof',   [PaymentController::class, 'uploadProof'])   ->name('payments.upload-proof');
    Route::get ('/payments/{booking}/finish',         [PaymentController::class, 'midtransFinish'])->name('payments.midtrans-finish');
    Route::post('/payments/{booking}/confirm',        [PaymentController::class, 'confirmManual']) ->name('payments.confirm-manual');
    Route::post('/payments/{booking}/reject-manual',  [PaymentController::class, 'rejectManual'])  ->name('payments.reject-manual');

    // Reports
    Route::get('/reports',             [ReportController::class, 'index'])      ->name('reports.index');
    Route::get('/reports/export-pdf',  [ReportController::class, 'exportPdf'])  ->name('reports.export-pdf');
    Route::get('/reports/export-excel',[ReportController::class, 'exportExcel'])->name('reports.export-excel');

    // Scan Tiket
    Route::get ('/scan',        [ScanController::class, 'index']) ->name('scan.index');
    Route::post('/scan/verify', [ScanController::class, 'verify'])->name('scan.verify');

    // Manajemen Pengguna (admin only)
    Route::resource('users', UserController::class)->except(['show']);

    // Kalender Acara
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
});