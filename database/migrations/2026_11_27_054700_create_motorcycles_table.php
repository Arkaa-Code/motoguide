<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('brand');                          // merek, contoh: Honda
            $table->string('model');                          // model, contoh: Beat
            $table->unsignedSmallInteger('year');             // tahun
            $table->string('license_plate')->nullable();      // nomor polisi (opsional)
            $table->unsignedInteger('current_km')->default(0); // kilometer saat ini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};