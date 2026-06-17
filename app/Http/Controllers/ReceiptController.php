<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function show(Booking $booking): View|RedirectResponse
    {
        if (! $booking->isPaid()) {
            return redirect()->route('payments.show', $booking)->with('error', 'Bukti booking hanya muncul setelah pembayaran berhasil.');
        }

        return view('bookings.receipt', ['booking' => $booking]);
    }
}
