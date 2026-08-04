<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Deduplicate leave balances before adding unique index
        if (Schema::hasTable('leave_balances')) {
            $duplicates = DB::table('leave_balances')
                ->select('user_id', 'leave_type_id', 'year', DB::raw('MIN(id) as keep_id'))
                ->groupBy('user_id', 'leave_type_id', 'year')
                ->havingRaw('COUNT(*) > 1')
                ->get();

            foreach ($duplicates as $dup) {
                DB::table('leave_balances')
                    ->where('user_id', $dup->user_id)
                    ->where('leave_type_id', $dup->leave_type_id)
                    ->where('year', $dup->year)
                    ->where('id', '!=', $dup->keep_id)
                    ->delete();
            }

            Schema::table('leave_balances', function (Blueprint $table) {
                $table->unique(['user_id', 'leave_type_id', 'year'], 'leave_balances_user_type_year_unique');
            });
        }

        if (Schema::hasTable('leave_requests')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->index(['status', 'created_at'], 'leave_requests_status_created_index');
                $table->index(['user_id', 'status'], 'leave_requests_user_status_index');
                $table->index(['from_date', 'to_date'], 'leave_requests_date_range_index');
            });
        }

        if (Schema::hasTable('holidays')) {
            Schema::table('holidays', function (Blueprint $table) {
                $table->index('holiday_date', 'holidays_holiday_date_index');
            });
        }

        if (Schema::hasTable('overtime_requests')) {
            Schema::table('overtime_requests', function (Blueprint $table) {
                $table->index(['status', 'created_at'], 'overtime_requests_status_created_index');
                $table->index(['user_id', 'ot_date'], 'overtime_requests_user_date_index');
            });
        }

        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->index('attendance_date', 'attendances_attendance_date_index');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('leave_balances')) {
            Schema::table('leave_balances', function (Blueprint $table) {
                $table->dropUnique('leave_balances_user_type_year_unique');
            });
        }

        if (Schema::hasTable('leave_requests')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->dropIndex('leave_requests_status_created_index');
                $table->dropIndex('leave_requests_user_status_index');
                $table->dropIndex('leave_requests_date_range_index');
            });
        }

        if (Schema::hasTable('holidays')) {
            Schema::table('holidays', function (Blueprint $table) {
                $table->dropIndex('holidays_holiday_date_index');
            });
        }

        if (Schema::hasTable('overtime_requests')) {
            Schema::table('overtime_requests', function (Blueprint $table) {
                $table->dropIndex('overtime_requests_status_created_index');
                $table->dropIndex('overtime_requests_user_date_index');
            });
        }

        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropIndex('attendances_attendance_date_index');
            });
        }
    }
};
