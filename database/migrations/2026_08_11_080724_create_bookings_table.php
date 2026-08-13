<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Booking identification
            $table->string('booking_code')->unique();

            // Relationships
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->foreignId('hall_id')
                ->constrained('halls')
                ->restrictOnDelete();

            // Event information
            $table->string('event_name');
            $table->string('event_type')->nullable();

            // Booking dates
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            // Guest and pricing information
            $table->unsignedInteger('guest_count');
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('additional_charges', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            // Booking status
            $table->enum('status', [
                'enquiry',
                'pending',
                'confirmed',
                'completed',
                'cancelled',
            ])->default('pending');

            // Payment status
            $table->enum('payment_status', [
                'unpaid',
                'partial',
                'paid',
                'refunded',
            ])->default('unpaid');

            // Additional information
            $table->text('special_requirements')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            // Useful indexes
            $table->index('event_date');
            $table->index('status');
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};