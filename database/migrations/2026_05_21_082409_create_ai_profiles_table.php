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
        Schema::create('ai_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('prompt_style')->default('structured');
            $table->unsignedInteger('max_prompt_length')->nullable();
            $table->boolean('supports_long_context')->default(false);
            $table->boolean('supports_code_execution')->default(false);
            $table->boolean('supports_file_context')->default(false);
            $table->boolean('requires_short_instruction')->default(false);
            $table->string('default_output_format')->default('Markdown');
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
        Schema::dropIfExists('ai_profiles');
    }
};
