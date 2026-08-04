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
        Schema::create('salary_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Earnings
            $table->decimal('basic', 10, 2);
            $table->decimal('hra', 10, 2);
            $table->decimal('special_allowance', 10, 2);
            $table->decimal('gross_salary', 10, 2);

            // Deductions
            $table->decimal('pf', 10, 2);
            $table->decimal('pt', 10, 2)->default(200);
            $table->decimal('total_deduction', 10, 2);

            // Final
            $table->decimal('net_salary', 10, 2);

            $table->date('salary_month');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_structures');
    }
};
