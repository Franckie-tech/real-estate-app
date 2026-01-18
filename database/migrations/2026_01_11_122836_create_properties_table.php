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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignid('owner_id')->constrained('users')->cascadeOnDelete();
            $table->String('title');
            $table->String('description');
            $table->String('property_type');

            $table->String('purpose');
            $table->String('price')->nullable();
            $table->String('location');
            $table->String('area_sq_m')->nullable();
            $table->String('is_published')->default(false);
            $table->string('status')->default('pending'); 

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
