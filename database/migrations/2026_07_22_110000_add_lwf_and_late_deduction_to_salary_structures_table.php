<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_structures', function (Blueprint $table) {
            $table->decimal('lwf', 10, 2)->default(0)->after('tds');
            $table->decimal('late_deduction', 10, 2)->default(0)->after('lwf');
        });
    }

    public function down(): void
    {
        Schema::table('salary_structures', function (Blueprint $table) {
            $table->dropColumn(['lwf', 'late_deduction']);
        });
    }
};
