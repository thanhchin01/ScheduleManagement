<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // User sử dụng mã
            $table->foreignId('promo_id')->constrained('promotions')->cascadeOnDelete(); // Mã đã sử dụng
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete(); // Sử dụng cho đơn đặt nào
            $table->timestamp('used_at')->useCurrent(); // Thời điểm sử dụng mã

            $table->unique(['user_id', 'promo_id'], 'uq_user_promo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_promotions');
    }
};
