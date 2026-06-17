<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('customer_name');
            $table->string('whatsapp_number');
            $table->string('field_name');
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status')->default('Menunggu Pembayaran');
            $table->string('payment_method')->nullable();
            $table->unsignedInteger('total_price')->default(120000);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['booking_date', 'field_name', 'start_time', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
