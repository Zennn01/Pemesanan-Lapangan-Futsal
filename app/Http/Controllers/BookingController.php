<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\BookingCode;
use App\Support\FutsalSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $date = (string) $request->query('date');
        $field = (string) $request->query('field');
        $start = (string) $request->query('start');

        if (! $this->isSelectableSlot($date, $field, $start)) {
            return redirect()->route('schedule.index')->with('error', 'Pilih jam kosong dari jadwal 3 hari yang tersedia.');
        }

        return view('bookings.create', [
            'date' => $date,
            'field' => $field,
            'start' => $start,
            'end' => FutsalSchedule::endTimeFor($start),
            'durations' => FutsalSchedule::durations(),
            'hourlyPrice' => FutsalSchedule::HOURLY_PRICE,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'booking_date' => ['required', 'date', Rule::in(array_keys(FutsalSchedule::allowedDates()))],
            'field_name' => ['required', Rule::in(FutsalSchedule::fields())],
            'start_time' => ['required', Rule::in(array_column(FutsalSchedule::slots(), 'start'))],
            'duration_hours' => ['required', 'integer', Rule::in(FutsalSchedule::durations())],
        ]);

        $endTime = FutsalSchedule::endTimeForDuration($validated['start_time'], (int) $validated['duration_hours']);

        if ($endTime === null) {
            return back()->withInput()->withErrors([
                'duration_hours' => 'Durasi melewati jam operasional. Pilih durasi yang lebih pendek.',
            ]);
        }

        if ($this->hasActiveBooking($validated['booking_date'], $validated['field_name'], $validated['start_time'], (int) $validated['duration_hours'])) {
            return back()->withInput()->withErrors([
                'start_time' => 'Rentang jam ini menyentuh booking aktif dan tidak bisa dipilih.',
            ]);
        }

        $booking = Booking::create([
            'booking_code' => BookingCode::make(),
            'customer_name' => $validated['customer_name'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'booking_date' => $validated['booking_date'],
            'field_name' => $validated['field_name'],
            'start_time' => $validated['start_time'],
            'end_time' => $endTime,
            'duration_hours' => (int) $validated['duration_hours'],
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
            'total_price' => FutsalSchedule::totalPrice((int) $validated['duration_hours']),
        ]);

        return redirect()->route('payments.show', $booking)->with('success', 'Data booking tersimpan sebagai Menunggu Pembayaran. Selesaikan pembayaran agar booking aktif.');
    }

    private function isSelectableSlot(string $date, string $field, string $start): bool
    {
        return array_key_exists($date, FutsalSchedule::allowedDates())
            && in_array($field, FutsalSchedule::fields(), true)
            && FutsalSchedule::slotExists($start)
            && ! $this->hasActiveBooking($date, $field, $start, 1);
    }

    private function hasActiveBooking(string $date, string $field, string $start, int $durationHours): bool
    {
        $requestedStarts = FutsalSchedule::coveredStarts($start, $durationHours);

        return Booking::query()
            ->where('booking_date', $date)
            ->where('field_name', $field)
            ->whereIn('status', [Booking::STATUS_BOOKING_AKTIF, Booking::STATUS_SELESAI])
            ->get()
            ->contains(function (Booking $booking) use ($requestedStarts) {
                $bookedStarts = FutsalSchedule::coveredStarts(substr($booking->start_time, 0, 5), $booking->duration_hours);

                return count(array_intersect($requestedStarts, $bookedStarts)) > 0;
            });
    }
}
