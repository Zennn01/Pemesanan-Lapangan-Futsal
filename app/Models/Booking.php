<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU_PEMBAYARAN = 'Menunggu Pembayaran';

    public const STATUS_PEMBAYARAN_BERHASIL = 'Pembayaran Berhasil';

    public const STATUS_BOOKING_AKTIF = 'Booking Aktif';

    public const STATUS_SELESAI = 'Selesai';

    public const STATUS_DIBATALKAN = 'Dibatalkan';

    protected $fillable = [
        'booking_code',
        'customer_name',
        'whatsapp_number',
        'field_name',
        'booking_date',
        'start_time',
        'end_time',
        'duration_hours',
        'status',
        'payment_method',
        'total_price',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'paid_at' => 'datetime',
            'total_price' => 'integer',
            'duration_hours' => 'integer',
        ];
    }

    public function isPaid(): bool
    {
        return in_array($this->status, [self::STATUS_PEMBAYARAN_BERHASIL, self::STATUS_BOOKING_AKTIF, self::STATUS_SELESAI], true);
    }
}
