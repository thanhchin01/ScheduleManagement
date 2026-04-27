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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('bookings')->cascadeOnDelete(); // 1 đơn đặt chỗ chỉ có 1 đánh giá
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Ai đánh giá
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete(); // Đánh giá dịch vụ nào
            $table->tinyInteger('rating'); // Số sao (1-5)
            $table->text('comment')->nullable(); // Nội dung đánh giá
            $table->json('images')->nullable(); // Ảnh đính kèm trong đánh giá (JSON)
            $table->text('partner_reply')->nullable(); // Phản hồi của chủ sân/tiệm
            $table->timestamps();

            $table->index(['service_id', 'rating'], 'idx_reviews_service');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
