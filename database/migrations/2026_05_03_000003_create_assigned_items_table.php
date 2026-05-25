<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assigned_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_profile_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('item_id'); // polymorphic - ict_equipment or office_supply
            $table->string('item_type'); // ict_equipment, office_supply
            $table->integer('quantity')->default(1);
            $table->date('date_assigned');
            $table->date('date_returned')->nullable();
            $table->string('status')->default('assigned'); // assigned, returned, damaged, lost
            $table->text('notes')->nullable();
            $table->foreignId('assigned_by')->constrained('users')->onDelete('cascade');
            $table->string('qr_code')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assigned_items');
    }
};
