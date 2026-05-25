<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_profile_id')->constrained()->onDelete('cascade');
            $table->string('item_type'); // ict_equipment, office_supply
            $table->unsignedBigInteger('item_id'); // polymorphic - ict_equipment or office_supply
            $table->integer('quantity_requested');
            $table->integer('quantity_approved')->nullable();
            $table->text('reason')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected, partially_approved
            $table->text('approval_notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_requests');
    }
};
