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
        Schema::create('phase_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phase_definition_id')->constrained()->cascadeOnDelete();
            $table->string('item_label');
            $table->boolean('is_required')->default(true);
            $table->string('status')->default('pending');
            $table->text('evidence_note')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phase_checklist_items');
    }
};
