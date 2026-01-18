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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            
            // Foreign Keys
            $table->foreignId('property_id')
                  ->constrained('properties')
                  ->onDelete('cascade');
                  
            $table->foreignId('buyer_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            
            // Visit Details
            $table->date('visit_date');
            $table->time('visit_time')->nullable();
            $table->text('message')->nullable();
            
            // Status: PENDING, CONFIRMED, CANCELLED
            $table->enum('status', ['PENDING', 'CONFIRMED', 'CANCELLED'])
                  ->default('PENDING');
            
            $table->timestamps();
            
            // Index for faster queries
            $table->index(['property_id', 'buyer_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};