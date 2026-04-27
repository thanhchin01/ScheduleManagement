<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phòng chat — hỗ trợ 2 loại:
     * - INDIVIDUAL: Chat riêng 1-1 giữa 2 user.
     * - MATCH: Chat nhóm gắn với một bài đăng tìm người.
     */
    public function up(): void
    {
        Schema::create('chat_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('INDIVIDUAL'); // Loại phòng: INDIVIDUAL (1-1), MATCH (nhóm theo bài đăng)
            $table->foreignId('match_post_id')
                  ->nullable()
                  ->constrained('match_posts')
                  ->nullOnDelete(); // Nếu là phòng MATCH thì gắn với bài đăng nào
            $table->string('name')->nullable();  // Tên phòng (chỉ dùng cho loại MATCH)
            $table->timestamps();
        });

        Schema::create('chat_room_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_room_id')->constrained('chat_rooms')->cascadeOnDelete(); // Thuộc phòng nào
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();           // Thành viên
            $table->timestamp('last_read_at')->nullable(); // Thời điểm đọc tin nhắn cuối cùng (để tính unread count)
            $table->timestamps();

            $table->unique(['chat_room_id', 'user_id'], 'uq_room_member');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_room_members');
        Schema::dropIfExists('chat_rooms');
    }
};
