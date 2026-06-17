<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Support\FutsalSchedule;
use Tests\TestCase;

class FullBookingFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Ekstensi pdo_sqlite tidak tersedia di environment ini.');
        }

        $this->artisan('migrate:fresh');
    }

    public function test_booking_stays_pending_until_payment_success_then_locks_slot(): void
    {
        $date = array_key_first(FutsalSchedule::allowedDates());

        $response = $this->post('/booking', [
            'customer_name' => 'Rina',
            'whatsapp_number' => '081111111111',
            'booking_date' => $date,
            'field_name' => 'Lapangan A',
            'start_time' => '10:00',
            'duration_hours' => 2,
        ]);

        $booking = Booking::query()->firstOrFail();

        $response->assertRedirect(route('payments.show', $booking));
        $this->assertSame(Booking::STATUS_MENUNGGU_PEMBAYARAN, $booking->status);
        $this->assertSame('12:00:00', $booking->end_time);
        $this->assertSame(240000, $booking->total_price);

        $this->get('/jadwal?date='.$date)
            ->assertOk()
            ->assertSee(route('bookings.create', [
                'date' => $date,
                'field' => 'Lapangan A',
                'start' => '10:00',
            ], false));

        $this->post(route('payments.store', $booking), [
            'payment_method' => 'QRIS',
        ])->assertRedirect(route('bookings.receipt', $booking));

        $booking->refresh();
        $this->assertSame(Booking::STATUS_BOOKING_AKTIF, $booking->status);

        $this->get('/jadwal?date='.$date)
            ->assertOk()
            ->assertSee('Sudah Dibooking')
            ->assertDontSee(route('bookings.create', [
                'date' => $date,
                'field' => 'Lapangan A',
                'start' => '10:00',
            ], false));
    }

    public function test_receipt_only_shows_after_payment_success(): void
    {
        $date = array_key_first(FutsalSchedule::allowedDates());
        $booking = Booking::create([
            'booking_code' => 'BK-FUTSAL-TEST-0002',
            'customer_name' => 'Doni',
            'whatsapp_number' => '082222222222',
            'field_name' => 'Lapangan B',
            'booking_date' => $date,
            'start_time' => '11:00',
            'end_time' => '12:00',
            'duration_hours' => 1,
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
        ]);

        $this->get(route('bookings.receipt', $booking))
            ->assertRedirect(route('payments.show', $booking));

        $booking->update([
            'status' => Booking::STATUS_BOOKING_AKTIF,
            'paid_at' => now(),
            'payment_method' => 'E-Wallet',
        ]);

        $this->get(route('bookings.receipt', $booking))
            ->assertOk()
            ->assertSee('Bukti Booking')
            ->assertSee('BK-FUTSAL-TEST-0002');
    }

    public function test_admin_can_view_and_finish_active_booking(): void
    {
        $date = array_key_first(FutsalSchedule::allowedDates());
        $booking = Booking::create([
            'booking_code' => 'BK-FUTSAL-TEST-0003',
            'customer_name' => 'Sari',
            'whatsapp_number' => '083333333333',
            'field_name' => 'Lapangan A',
            'booking_date' => $date,
            'start_time' => '13:00',
            'end_time' => '14:00',
            'duration_hours' => 1,
            'status' => Booking::STATUS_BOOKING_AKTIF,
            'payment_method' => 'Bayar Kasir',
            'paid_at' => now(),
        ]);

        $this->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Sari');

        $this->patch(route('admin.bookings.finish', $booking))
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_SELESAI,
        ]);
    }
}
