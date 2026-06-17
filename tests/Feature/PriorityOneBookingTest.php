<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Support\FutsalSchedule;
use Tests\TestCase;

class PriorityOneBookingTest extends TestCase
{
    public function test_home_page_loads_with_schedule_cta(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Booking lapangan futsal lebih mudah')
            ->assertSee('Lihat Jadwal');
    }

    public function test_schedule_shows_three_days_and_available_slots(): void
    {
        $this->get('/jadwal')
            ->assertOk()
            ->assertSee('Hari Ini')
            ->assertSee('Besok')
            ->assertSee('Lusa')
            ->assertSee('Tersedia');
    }

    public function test_active_booking_slot_is_gray_and_not_linked_to_booking_form(): void
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Ekstensi pdo_sqlite tidak tersedia di environment ini.');
        }

        $this->artisan('migrate:fresh');

        $date = array_key_first(FutsalSchedule::allowedDates());

        Booking::create([
            'booking_code' => 'BK-FUTSAL-TEST-0001',
            'customer_name' => 'Andi',
            'whatsapp_number' => '08123456789',
            'field_name' => 'Lapangan A',
            'booking_date' => $date,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'duration_hours' => 1,
            'status' => Booking::STATUS_BOOKING_AKTIF,
        ]);

        $this->get('/jadwal?date='.$date)
            ->assertOk()
            ->assertSee('Sudah Dibooking')
            ->assertDontSee(route('bookings.create', [
                'date' => $date,
                'field' => 'Lapangan A',
                'start' => '08:00',
            ], false));
    }

    public function test_customer_can_submit_booking_as_pending_payment(): void
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Ekstensi pdo_sqlite tidak tersedia di environment ini.');
        }

        $this->artisan('migrate:fresh');

        $date = array_key_first(FutsalSchedule::allowedDates());

        $this->post('/booking', [
            'customer_name' => 'Budi',
            'whatsapp_number' => '081234567890',
            'booking_date' => $date,
            'field_name' => 'Lapangan A',
            'start_time' => '09:00',
            'duration_hours' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'customer_name' => 'Budi',
            'field_name' => 'Lapangan A',
            'booking_date' => $date,
            'start_time' => '09:00:00',
            'duration_hours' => 1,
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
        ]);
    }
}
