<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tin nhắn trong các phòng chat.
     * Index theo chat_room_id + created_at để load theo thứ tự thời gian hiệu quả.
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_room_id')->constrained('chat_rooms')->cascadeOnDelete(); // Tin nhắn thuộc phòng nào
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();         // Ai gửi
            $table->text('message_text');          // Nội dung tin nhắn
            $table->string('type', 20)->default('TEXT'); // Loại: TEXT, IMAGE, SYSTEM (thông báo tự động)
            $table->json('attachments')->nullable(); // Đính kèm ảnh/file (JSON array URL)
            $table->timestamps();

            // Index để load lịch sử chat theo thứ tự thời gian
            $table->index(['chat_room_id', 'created_at'], 'idx_messages_room_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
