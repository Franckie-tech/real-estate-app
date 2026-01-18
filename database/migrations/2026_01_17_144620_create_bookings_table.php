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
            $table->timestamps();

            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->enum('booking_type', ['NIGHTLY', 'MONTHLY']);

            $table->date('start_date');
            $table->date('end_date');

            $table->decimal('total_price', 10, 2);

            $table->enum('status', [
                'PENDING',
                'CONFIRMED',
                'REJECTED',
                'CANCELLED',
                'COMPLETED'
            ])->default('PENDING');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
