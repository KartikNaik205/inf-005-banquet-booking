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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            /*
             * User receiving the notification.
             * Nullable so the system can support
             * system-wide notifications in the future.
             */
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            /*
             * Notification category.
             *
             * Examples:
             * booking_created
             * booking_updated
             * booking_cancelled
             * payment_received
             * payment_updated
             * payment_refunded
             * invoice_created
             * invoice_overdue
             * event_created
             * event_updated
             * event_reminder
             * expense_created
             */
            $table->string('type', 100);

            /*
             * Notification heading.
             */
            $table->string('title');

            /*
             * Human-readable notification message.
             */
            $table->text('message');

            /*
             * Optional structured data related to
             * the notification.
             *
             * Example:
             * {
             *     "booking_id": 15,
             *     "customer_id": 4
             * }
             */
            $table->json('data')->nullable();

            /*
             * NULL = unread
             * Timestamp = read
             */
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            /*
             * Indexes for frequently used queries.
             */
            $table->index(['user_id', 'read_at']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};