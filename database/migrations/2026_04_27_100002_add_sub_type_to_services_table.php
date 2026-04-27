<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // sub_type: '5v5','7v7','11v11' cho SOCCER; 'pocket','carom' cho BILLIARDS; null cho cac mon con lai
            $table->string('sub_type', 50)->nullable()->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('sub_type');
        });
    }
};
