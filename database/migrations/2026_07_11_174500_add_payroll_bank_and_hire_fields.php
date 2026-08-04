<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('bank_name')->nullable()->after('salary');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_ifsc', 20)->nullable()->after('bank_account_number');
            $table->string('pan_number', 20)->nullable()->after('bank_ifsc');
            $table->string('uan_number', 30)->nullable()->after('pan_number');
            $table->string('esi_number', 30)->nullable()->after('uan_number');
        });

        Schema::table('salary_structures', function (Blueprint $table) {
            $table->decimal('esi', 12, 2)->default(0)->after('pt');
            $table->decimal('tds', 12, 2)->default(0)->after('esi');
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->foreignId('converted_user_id')->nullable()->after('current_stage')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('converted_user_id');
        });

        Schema::table('salary_structures', function (Blueprint $table) {
            $table->dropColumn(['esi', 'tds']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name',
                'bank_account_number',
                'bank_ifsc',
                'pan_number',
                'uan_number',
                'esi_number',
            ]);
        });
    }
};
