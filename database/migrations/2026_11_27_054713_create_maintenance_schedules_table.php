<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motorcycle_id')->constrained()->cascadeOnDelete();
            $table->string('item_name');                          // contoh: Ganti oli mesin
            $table->unsignedInteger('interval_km')->nullable();   // setiap berapa km
            $table->unsignedSmallInteger('interval_months')->nullable(); // setiap berapa bulan
            $table->unsignedInteger('last_service_km')->default(0);
            $table->date('last_service_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};