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
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            // Event identification
            $table->string('event_code')->unique();

            // Event information
            $table->string('name');
            $table->string('event_type')->nullable();
            $table->text('description')->nullable();

            // Event schedule
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            // Guest information
            $table->unsignedInteger('guest_count');

            // Event status
            $table->enum('status', [
                'planned',
                'ongoing',
                'completed',
                'cancelled',
            ])->default('planned');

            // Additional information
            $table->text('special_requirements')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            // Useful indexes
            $table->index('event_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};