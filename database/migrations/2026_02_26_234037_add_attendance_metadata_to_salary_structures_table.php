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
        Schema::table('salary_structures', function (Blueprint $table) {
            $table->integer('present_days')->default(0)->after('salary_month');
            $table->integer('leave_days')->default(0)->after('present_days');
            $table->integer('weekoffs_count')->default(0)->after('leave_days');
            $table->integer('paid_holidays_count')->default(0)->after('weekoffs_count');
            $table->integer('paid_days')->default(0)->after('paid_holidays_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_structures', function (Blueprint $table) {
            //
        });
    }
};
