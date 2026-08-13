<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Add Start Date and End Date
        |--------------------------------------------------------------------------
        */

        Schema::table('bookings', function (Blueprint $table) {
            $table->date('start_date')->nullable()->after('event_date');
            $table->date('end_date')->nullable()->after('start_date');
        });

        /*
        |--------------------------------------------------------------------------
        | Migrate Existing Booking Dates
        |--------------------------------------------------------------------------
        |
        | Existing bookings currently have:
        |
        | event_date + number_of_days
        |
        | Convert them to:
        |
        | start_date + end_date
        |
        | Dates are inclusive, so:
        |
        | start_date = event_date
        | end_date   = event_date + (number_of_days - 1)
        |
        */

        DB::table('bookings')
            ->whereNotNull('event_date')
            ->orderBy('id')
            ->eachById(function ($booking) {
                $startDate = Carbon::parse($booking->event_date);

                $numberOfDays = max(
                    1,
                    (int) ($booking->number_of_days ?? 1)
                );

                $endDate = $startDate->copy()
                    ->addDays($numberOfDays - 1);

                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update([
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                    ]);
            });

        /*
        |--------------------------------------------------------------------------
        | Make the New Columns Required
        |--------------------------------------------------------------------------
        |
        | At this point existing records have been populated.
        |
        */

        Schema::table('bookings', function (Blueprint $table) {
            $table->date('start_date')->nullable(false)->change();
            $table->date('end_date')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'start_date',
                'end_date',
            ]);
        });
    }
};