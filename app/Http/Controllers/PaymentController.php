<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\FutsalSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Booking $booking): View
    {
        return view('payments.show', [
            'booking' => $booking,
            'methods' => ['QRIS', 'Virtual Account', 'E-Wallet', 'Bayar Kasir'],
        ]);
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== Booking::STATUS_MENUNGGU_PEMBAYARAN) {
            return redirect()->route('bookings.receipt', $booking)->with('success', 'Booking ini sudah diproses.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['QRIS', 'Virtual Account', 'E-Wallet', 'Bayar Kasir'])],
        ]);

        $requestedStarts = FutsalSchedule::coveredStarts(substr($booking->start_time, 0, 5), $booking->duration_hours);

        $conflict = Booking::query()
            ->whereKeyNot($booking->id)
            ->where('booking_date', $booking->booking_date)
            ->where('field_name', $booking->field_name)
            ->whereIn('status', [Booking::STATUS_BOOKING_AKTIF, Booking::STATUS_SELESAI])
            ->get()
            ->contains(function (Booking $activeBooking) use ($requestedStarts) {
                $bookedStarts = FutsalSchedule::coveredStarts(substr($activeBooking->start_time, 0, 5), $activeBooking->duration_hours);

                return count(array_intersect($requestedStarts, $bookedStarts)) > 0;
            });

        if ($conflict) {
            $booking->update(['status' => Booking::STATUS_DIBATALKAN]);

            return redirect()->route('schedule.index')->with('error', 'Slot sudah dibooking pelanggan lain. Booking ini dibatalkan.');
        }

        $booking->update([
            'payment_method' => $validated['payment_method'],
            'status' => Booking::STATUS_BOOKING_AKTIF,
            'paid_at' => now(),
        ]);

        return redirect()->route('bookings.receipt', $booking)->with('success', 'Pembayaran berhasil. Booking aktif dan jadwal sudah terkunci.');
    }
}
