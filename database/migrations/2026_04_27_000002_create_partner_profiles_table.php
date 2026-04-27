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
        Schema::create('partner_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete(); // Liên kết với bảng users (1-1)
            $table->string('business_name'); // Tên doanh nghiệp/hộ kinh doanh
            $table->string('tax_code', 50)->nullable(); // Mã số thuế
            $table->text('business_license_url')->nullable(); // Link ảnh giấy phép kinh doanh
            $table->decimal('commission_rate', 5, 2)->default(10.00); // Tỷ lệ hoa hồng sàn thu (%)
            $table->decimal('balance', 15, 2)->default(0.00); // Số dư ví tiền của đối tác
            $table->string('status', 20)->default('PENDING'); // Trạng thái duyệt: PENDING, ACTIVE, REJECTED, SUSPENDED
            $table->foreignId('approved_by')->nullable()->constrained('admins')->nullOnDelete(); // Admin là người duyệt hồ sơ này
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_profiles');
    }
};
