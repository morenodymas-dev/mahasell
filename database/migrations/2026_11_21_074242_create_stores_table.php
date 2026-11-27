<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('area_name'); // Contoh: Dramaga, Kab. Bogor / Dago, Bandung
            $table->decimal('latitude', 10, 8);  // Wajib ada untuk hitung radius Haversine
            $table->decimal('longitude', 11, 8); // Wajib ada untuk hitung radius Haversine
            $table->boolean('is_danusan')->default(false); // Penanda lapak organisasi/danusan
            $table->string('danusan_purpose')->nullable(); // Tujuan kegiatan danusan
            $table->enum('status', ['active', 'suspended'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};