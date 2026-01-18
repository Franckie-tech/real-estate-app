<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->enum('booking_type', ['NIGHTLY', 'MONTHLY', 'BOTH'])
                  ->nullable()
                  ->after('purpose');

            $table->decimal('price_per_night', 10, 2)
                  ->nullable()
                  ->after('booking_type');

            $table->decimal('price_per_month', 10, 2)
                  ->nullable()
                  ->after('price_per_night');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'booking_type',
                'price_per_night',
                'price_per_month',
            ]);
        });
    }
};
