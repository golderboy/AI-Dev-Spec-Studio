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
        Schema::create('project_presets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('description')->nullable();
            $table->string('default_project_type')->nullable();
            $table->string('default_read_write_mode')->nullable();
            $table->json('default_intake_json')->nullable();
            $table->longText('default_design_rules')->nullable();
            $table->longText('default_skill_rules')->nullable();
            $table->longText('default_prompt_rules')->nullable();
            $table->json('quality_rules_json')->nullable();
            $table->boolean('is_healthcare')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_presets');
    }
};
