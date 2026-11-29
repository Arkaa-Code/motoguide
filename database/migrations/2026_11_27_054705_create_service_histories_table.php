<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motorcycle_id')->constrained()->cascadeOnDelete();
            $table->date('service_date');                       // tanggal servis
            $table->unsignedInteger('km');                      // kilometer saat servis
            $table->string('service_type');                     // jenis servis
            $table->text('replaced_parts')->nullable();         // komponen yang diganti
            $table->unsignedInteger('cost')->default(0);        // biaya (rupiah)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_histories');
    }
};