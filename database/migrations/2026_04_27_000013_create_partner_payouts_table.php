<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partner_profiles')->cascadeOnDelete(); // Chuyển tiền cho đối tác nào
            $table->decimal('amount', 15, 2); // Tổng doanh thu trong kỳ
            $table->decimal('commission_deducted', 15, 2); // Số tiền hoa hồng sàn giữ lại
            $table->decimal('net_amount', 15, 2); // Số tiền thực tế chuyển cho đối tác
            $table->date('period_start')->nullable(); // Bắt đầu kỳ đối soát
            $table->date('period_end')->nullable(); // Kết thúc kỳ đối soát
            $table->string('bank_account', 50)->nullable(); // Số tài khoản nhận tiền
            $table->string('bank_name', 100)->nullable(); // Tên ngân hàng
            $table->string('status', 20)->default('PENDING'); // PENDING, PROCESSING, COMPLETED, FAILED
            $table->foreignId('processed_by')->nullable()->constrained('admins')->nullOnDelete(); // Admin thực hiện lệnh chuyển tiền
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_payouts');
    }
};
