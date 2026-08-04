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
        Schema::table('shifts', function (Blueprint $table) {
            $table->integer('overtime_min_mins')->default(30)->after('grace_period_mins');
            $table->integer('allowed_late_count')->default(3)->after('overtime_min_mins');
            $table->boolean('auto_half_day_on_late')->default(false)->after('allowed_late_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropColumn(['overtime_min_mins', 'allowed_late_count', 'auto_half_day_on_late']);
        });
    }
};
