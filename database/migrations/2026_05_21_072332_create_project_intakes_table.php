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
        Schema::create('project_intakes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->text('problem_statement')->nullable();
            $table->text('project_goal')->nullable();
            $table->text('primary_users')->nullable();
            $table->text('secondary_users')->nullable();
            $table->text('data_source')->nullable();
            $table->string('read_write_mode')->default('Read Only');
            $table->text('known_tables')->nullable();
            $table->text('known_fields')->nullable();
            $table->text('screens_required')->nullable();
            $table->text('filters_required')->nullable();
            $table->text('reports_required')->nullable();
            $table->text('charts_required')->nullable();
            $table->text('constraints')->nullable();
            $table->text('non_goals')->nullable();
            $table->json('target_ai_tools')->nullable();
            $table->json('export_documents')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_intakes');
    }
};
