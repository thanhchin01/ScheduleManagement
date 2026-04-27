<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Danh sách người tham gia vào một bài đăng tìm người chơi.
     * Chủ bài đăng có thể duyệt hoặc từ chối từng người.
     */
    public function up(): void
    {
        Schema::create('match_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_post_id')->constrained('match_posts')->cascadeOnDelete(); // Bài đăng tương ứng
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();             // Người muốn tham gia
            $table->string('status', 20)->default('PENDING'); // Trạng thái: PENDING (chờ), JOINED (được chấp nhận), REJECTED (bị từ chối)
            $table->text('note')->nullable();                  // Ghi chú/lời nhắn khi tham gia
            $table->timestamps();

            // Mỗi user chỉ tham gia 1 lần vào 1 bài đăng
            $table->unique(['match_post_id', 'user_id'], 'uq_participant');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_participants');
    }
};
