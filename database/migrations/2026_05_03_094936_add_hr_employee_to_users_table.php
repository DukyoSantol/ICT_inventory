<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('hr_employee_id')->nullable()->after('id');
            $table->enum('hr_employee_type', ['regular', 'contractual'])->nullable()->after('hr_employee_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['hr_employee_id', 'hr_employee_type']);
        });
    }
};
