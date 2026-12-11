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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number', 20)->unique();
            $table->string('model');
            $table->string('type', 20);
            $table->unsignedSmallInteger('year');
            $table->string('color', 30)->nullable();
            $table->unsignedTinyInteger('seats')->nullable();
            $table->decimal('rate_per_day', 10, 2);
            $table->string('status', 20)->default('Available');
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
