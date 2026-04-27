<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chi tiết sản phẩm đi kèm trong một đơn đặt sân.
     * Snapshot giá tại thời điểm đặt để tránh sai lệch khi giá thay đổi.
     */
    public function up(): void
    {
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete(); // Thuộc đơn đặt chỗ nào
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete(); // Sản phẩm nào
            $table->integer('quantity')->default(1);       // Số lượng đặt
            $table->decimal('price', 12, 2);               // Giá tại thời điểm đặt (snapshot)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
