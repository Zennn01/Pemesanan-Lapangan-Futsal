<?php

use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedule.index');
Route::get('/booking', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/pembayaran/{booking}', [PaymentController::class, 'show'])->name('payments.show');
Route::post('/pembayaran/{booking}', [PaymentController::class, 'store'])->name('payments.store');
Route::get('/bukti-booking/{booking}', [ReceiptController::class, 'show'])->name('bookings.receipt');

Route::get('/admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
Route::get('/admin/bookings/{booking}', [AdminBookingController::class, 'show'])->name('admin.bookings.show');
Route::patch('/admin/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('admin.bookings.cancel');
Route::patch('/admin/bookings/{booking}/finish', [AdminBookingController::class, 'finish'])->name('admin.bookings.finish');
