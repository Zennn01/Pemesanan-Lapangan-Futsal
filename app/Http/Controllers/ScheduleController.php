<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\FutsalSchedule;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $allowedDates = FutsalSchedule::allowedDates();
        $selectedDate = $request->query('date', array_key_first($allowedDates));

        if (! array_key_exists($selectedDate, $allowedDates)) {
            $selectedDate = array_key_first($allowedDates);
        }

        try {
            $activeBookings = Booking::query()
                ->where('booking_date', $selectedDate)
                ->whereIn('status', [Booking::STATUS_BOOKING_AKTIF, Booking::STATUS_SELESAI])
                ->get();

            $bookedSlots = collect();

            foreach ($activeBookings as $booking) {
                foreach (FutsalSchedule::coveredStarts(substr($booking->start_time, 0, 5), $booking->duration_hours) as $start) {
                    $bookedSlots->put($booking->field_name.'|'.$start, true);
                }
            }
        } catch (QueryException) {
            $bookedSlots = collect();
        }

        return view('schedule.index', [
            'allowedDates' => $allowedDates,
            'selectedDate' => $selectedDate,
            'fields' => FutsalSchedule::fields(),
            'slots' => FutsalSchedule::slots(),
            'bookedSlots' => $bookedSlots,
        ]);
    }
}
