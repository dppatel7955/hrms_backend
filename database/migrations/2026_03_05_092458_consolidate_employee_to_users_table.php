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
        // 1. Add employee columns to users table
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'employee_code')) {
                $table->string('employee_code')->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('users', 'department_id')) {
                $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('users', 'designation_id')) {
                $table->foreignId('designation_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('users', 'dob')) {
                $table->date('dob')->nullable();
            }
            if (! Schema::hasColumn('users', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->nullable();
            }
            if (! Schema::hasColumn('users', 'marital_status')) {
                $table->string('marital_status')->nullable();
            }
            if (! Schema::hasColumn('users', 'alternate_phone')) {
                $table->string('alternate_phone')->nullable();
            }
            if (! Schema::hasColumn('users', 'joining_date')) {
                $table->date('joining_date')->nullable();
            }
            if (! Schema::hasColumn('users', 'employment_type')) {
                $table->enum('employment_type', ['full-time', 'part-time', 'intern', 'contract'])->default('full-time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'employee_code', 'department_id', 'designation_id', 'dob', 'gender',
                'marital_status', 'alternate_phone', 'joining_date', 'employment_type', 'employee_status',
            ]);
        });
    }
};
