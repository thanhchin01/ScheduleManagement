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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete(); // Dịch vụ thuộc chi nhánh nào
            $table->string('name'); // Tên dịch vụ (Ví dụ: Sân số 1, Phòng Studio A)
            $table->string('category', 30); // Loại hình: BADMINTON, SOCCER, STUDIO, BOARDGAME, PICKLEBALL
            $table->text('description')->nullable(); // Mô tả chi tiết dịch vụ
            $table->decimal('base_price_per_hour', 12, 2); // Giá thuê cơ bản mỗi giờ
            $table->json('image_urls')->nullable(); // Danh sách ảnh dịch vụ (định dạng JSON)
            $table->boolean('is_active')->default(true); // Trạng thái sẵn sàng kinh doanh
            $table->timestamps();

            $table->index('category', 'idx_services_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
