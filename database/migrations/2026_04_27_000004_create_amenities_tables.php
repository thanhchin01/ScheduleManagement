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
        Schema::create('amenities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // Tên tiện ích (Ví dụ: Wifi, Bãi đỗ xe, Tắm nước nóng)
            $table->string('icon_class', 50)->nullable(); // Class CSS cho icon (Ví dụ: fa-wifi)
            $table->timestamps();
        });

        Schema::create('location_amenities', function (Blueprint $table) {
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete(); // Liên kết với chi nhánh
            $table->foreignId('amenity_id')->constrained('amenities')->cascadeOnDelete(); // Liên kết với tiện ích
            $table->primary(['location_id', 'amenity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_amenities');
        Schema::dropIfExists('amenities');
    }
};
