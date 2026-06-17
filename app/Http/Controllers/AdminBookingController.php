<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(): View
    {
        $today = today()->toDateString();

        return view('admin.bookings.index', [
            'bookings' => Booking::query()->latest()->get(),
            'activeToday' => Booking::query()->where('booking_date', $today)->where('status', Booking::STATUS_BOOKING_AKTIF)->count(),
            'pendingCount' => Booking::query()->where('status', Booking::STATUS_MENUNGGU_PEMBAYARAN)->count(),
            'cancelledCount' => Booking::query()->where('status', Booking::STATUS_DIBATALKAN)->count(),
        ]);
    }

    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', ['booking' => $booking]);
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => Booking::STATUS_DIBATALKAN]);

        return back()->with('success', 'Booking dibatalkan.');
    }

    public function finish(Booking $booking): RedirectResponse
    {
        if ($booking->status === Booking::STATUS_BOOKING_AKTIF) {
            $booking->update(['status' => Booking::STATUS_SELESAI]);

            return back()->with('success', 'Booking ditandai selesai.');
        }

        return back()->with('error', 'Hanya Booking Aktif yang bisa ditandai selesai.');
    }
}
