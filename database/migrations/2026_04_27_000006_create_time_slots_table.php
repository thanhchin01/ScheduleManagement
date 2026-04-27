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
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete(); // Thuộc dịch vụ nào
            $table->tinyInteger('day_of_week'); // Ngày trong tuần: 0 (Chủ nhật) -> 6 (Thứ 7)
            $table->time('start_time'); // Giờ bắt đầu ca
            $table->time('end_time'); // Giờ kết thúc ca
            $table->decimal('price_modifier', 3, 2)->default(1.00); // Hệ số giá (x1.5 cho giờ vàng, x0.8 cho giờ vắng)
            $table->boolean('is_available')->default(true); // Có cho phép đặt chỗ khung giờ này không
            $table->timestamps();

            $table->unique(['service_id', 'day_of_week', 'start_time'], 'uq_slot_service_day_time');
            $table->index(['service_id', 'day_of_week', 'is_available'], 'idx_time_slots_lookup');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_slots');
    }
};
