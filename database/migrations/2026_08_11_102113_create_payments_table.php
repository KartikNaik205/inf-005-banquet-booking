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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('payment_code')->unique();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->decimal('amount', 12, 2);

            $table->enum('payment_type', [
                'advance',
                'installment',
                'final',
                'refund'
            ])->default('advance');

            $table->enum('payment_method', [
                'cash',
                'card',
                'bank_transfer',
                'upi',
                'online'
            ])->default('cash');

            $table->date('payment_date');

            $table->enum('status', [
                'pending',
                'completed',
                'failed',
                'refunded'
            ])->default('completed');

            $table->string('transaction_reference')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};