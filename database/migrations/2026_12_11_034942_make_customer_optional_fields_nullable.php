<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->date('birthdate')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('license_number')->nullable()->change();
            $table->date('license_expiry')->nullable()->change();
        });
    }

    public function down(): void
    {
        //
    }
};