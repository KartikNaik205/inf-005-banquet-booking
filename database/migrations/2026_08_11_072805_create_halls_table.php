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
        Schema::create('halls', function (Blueprint $table) {
            $table->id();

            $table->string('hall_code')->unique();

            $table->string('name');

            $table->text('description')->nullable();

            $table->unsignedInteger('capacity');

            $table->decimal('area', 10, 2)->nullable();

            $table->string('floor')->nullable();

            $table->string('hall_type')->nullable();

            $table->decimal('price_per_day', 12, 2);

            $table->enum('status', [
                'available',
                'maintenance',
                'inactive',
            ])->default('available');

            $table->text('amenities')->nullable();

            $table->text('address')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halls');
    }
};
