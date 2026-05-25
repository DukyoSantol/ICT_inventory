<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assigned_items', function (Blueprint $table) {
            $table->unsignedInteger('hr_employee_id')->nullable()->after('id');
            $table->enum('hr_employee_type', ['regular', 'contractual'])->nullable()->after('hr_employee_id');

            $table->dropForeign(['personnel_profile_id']);
            $table->dropColumn('personnel_profile_id');
        });
    }

    public function down(): void
    {
        Schema::table('assigned_items', function (Blueprint $table) {
            $table->unsignedBigInteger('personnel_profile_id')->nullable()->after('id');
            $table->foreign('personnel_profile_id')->references('id')->on('personnel_profiles');

            $table->dropColumn(['hr_employee_id', 'hr_employee_type']);
        });
    }
};
