<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ict_equipment', function (Blueprint $table) {
            $table->string('article')->nullable()->after('item_code');
            $table->string('expense_classification')->nullable()->after('article');
            $table->text('mains_specifications')->nullable()->after('specifications');
            $table->string('unit_classification')->nullable()->after('expense_classification');
        });
    }

    public function down(): void
    {
        Schema::table('ict_equipment', function (Blueprint $table) {
            $table->dropColumn(['article', 'expense_classification', 'mains_specifications', 'unit_classification']);
        });
    }
};
