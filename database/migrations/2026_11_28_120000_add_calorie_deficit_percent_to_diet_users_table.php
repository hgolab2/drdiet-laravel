<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('diet_users', 'calorie_deficit_percent')) {
            return;
        }

        Schema::table('diet_users', function (Blueprint $table): void {
            // درصد کسر کالری اختصاصی کاربر؛ خالی = مقدار تنظیمات (پیش‌فرض ۲۵٪)
            $table->decimal('calorie_deficit_percent', 5, 2)->nullable()->after('wrist_size');
        });
    }

    public function down(): void
    {
        Schema::table('diet_users', function (Blueprint $table): void {
            $table->dropColumn('calorie_deficit_percent');
        });
    }
};
