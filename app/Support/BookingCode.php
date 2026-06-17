<?php

namespace App\Support;

use App\Models\Booking;

class BookingCode
{
    public static function make(): string
    {
        do {
            $code = 'BK-FUTSAL-'.now()->format('ymd').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }
}
