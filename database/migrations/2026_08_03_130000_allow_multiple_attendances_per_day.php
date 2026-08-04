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
        Schema::table('attendances', function (Blueprint $table) {
            // First add standard index for user_id to satisfy foreign key requirement
            $table->index('user_id', 'attendances_user_id_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            // Now drop unique index
            $table->dropUnique('attendances_user_id_attendance_date_unique');
            
            // Add performance index for multi-session lookups
            $table->index(['user_id', 'attendance_date'], 'attendances_user_date_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_user_date_idx');
            $table->unique(['user_id', 'attendance_date'], 'attendances_user_id_attendance_date_unique');
            $table->dropIndex('attendances_user_id_idx');
        });
    }
};
