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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partner_profiles')->cascadeOnDelete(); // Thuộc về đối tác nào
            $table->string('name'); // Tên chi nhánh (Ví dụ: Sân cầu lông Quận 7)
            $table->text('address'); // Địa chỉ số nhà, tên đường
            $table->string('ward', 100)->nullable(); // Phường/Xã
            $table->string('district', 100)->nullable(); // Quận/Huyện
            $table->string('city', 100)->nullable(); // Thành phố/Tỉnh
            $table->decimal('latitude', 10, 8)->nullable(); // Vĩ độ (GPS)
            $table->decimal('longitude', 11, 8)->nullable(); // Kinh độ (GPS)
            $table->string('contact_phone', 20)->nullable(); // SĐT riêng của chi nhánh
            $table->boolean('is_active')->default(true); // Trạng thái hoạt động của chi nhánh
            $table->timestamps();

            // Indexes cho tìm kiếm theo vị trí
            $table->index(['latitude', 'longitude'], 'idx_locations_geo');
            $table->index(['city', 'district'], 'idx_locations_city_district');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
