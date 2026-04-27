<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sản phẩm (đồ ăn, nước uống) do chủ sân cung cấp tại chi nhánh.
     * User có thể đặt kèm khi booking sân.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete(); // Sản phẩm thuộc chi nhánh nào
            $table->string('name');                      // Tên sản phẩm (Ví dụ: Nước suối, Pocari Sweat)
            $table->string('category', 50)->default('DRINK'); // Phân loại: DRINK, FOOD, SNACK, EQUIPMENT
            $table->text('description')->nullable();     // Mô tả ngắn
            $table->decimal('price', 12, 2);             // Giá bán
            $table->text('image_url')->nullable();       // Ảnh sản phẩm
            $table->boolean('is_available')->default(true); // Còn hàng/Hết hàng
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
