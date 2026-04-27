<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Thông báo của ai
            $table->string('title'); // Tiêu đề thông báo
            $table->text('message'); // Nội dung chi tiết
            $table->string('type', 20); // Phân loại: BOOKING, PAYMENT, PROMOTION, SYSTEM, DISPUTE
            $table->unsignedBigInteger('related_id')->nullable(); // ID của đối tượng liên quan (Ví dụ: ID của booking)
            $table->boolean('is_read')->default(false); // Trạng thái đã đọc hay chưa
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
