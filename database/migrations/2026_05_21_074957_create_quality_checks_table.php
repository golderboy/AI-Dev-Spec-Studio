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
        Schema::create('quality_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('checklist_key');
            $table->string('checklist_label');
            $table->string('status');
            $table->text('message')->nullable();
            $table->string('severity')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();

            $table->index('project_id');
            $table->index('checklist_key');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_checks');
    }
};
