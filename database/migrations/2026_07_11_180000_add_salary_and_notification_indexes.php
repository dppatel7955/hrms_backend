<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('salary_structures')) {
            $duplicates = DB::table('salary_structures')
                ->select('user_id', 'salary_month', DB::raw('MIN(id) as keep_id'))
                ->groupBy('user_id', 'salary_month')
                ->havingRaw('COUNT(*) > 1')
                ->get();

            foreach ($duplicates as $dup) {
                DB::table('salary_structures')
                    ->where('user_id', $dup->user_id)
                    ->where('salary_month', $dup->salary_month)
                    ->where('id', '!=', $dup->keep_id)
                    ->delete();
            }

            Schema::table('salary_structures', function (Blueprint $table) {
                $table->index('salary_month', 'salary_structures_salary_month_index');
                $table->unique(['user_id', 'salary_month'], 'salary_structures_user_month_unique');
            });
        }

        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->index(['notifiable_type', 'notifiable_id', 'read_at'], 'notifications_notifiable_read_index');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('salary_structures')) {
            Schema::table('salary_structures', function (Blueprint $table) {
                $table->dropUnique('salary_structures_user_month_unique');
                $table->dropIndex('salary_structures_salary_month_index');
            });
        }

        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('notifications_notifiable_read_index');
            });
        }
    }
};
