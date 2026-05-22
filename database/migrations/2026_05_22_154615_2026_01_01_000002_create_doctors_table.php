<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization');
            $table->decimal('regular_checkup_fee', 10, 2);
            $table->decimal('specialized_consultation_fee', 10, 2);
            $table->string('clinic_schedule');
            $table->enum('status', ['Available', 'On Leave', 'Fully Booked'])->default('Available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};