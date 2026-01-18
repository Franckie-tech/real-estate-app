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
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignid('user_id')->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->String('phone');
            $table->String('address');
            $table->String('license_number');
            $table->String('nida_number');
            $table->String('operating_area');
            $table->boolean('approved')->default(false);
            $table->String('lipa_number');

        });

       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
