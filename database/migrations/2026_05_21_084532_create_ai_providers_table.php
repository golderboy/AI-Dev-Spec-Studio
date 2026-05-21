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
        Schema::create('ai_providers', function (Blueprint $table) {
            $table->id();
            $table->string('provider_name');
            $table->string('slug')->unique();
            $table->string('provider_type');
            $table->string('api_base_url')->nullable();
            $table->string('api_key_env_name')->nullable();
            $table->string('default_model')->nullable();
            $table->decimal('default_temperature', 3, 2)->default(0.20);
            $table->unsignedInteger('timeout_seconds')->default(30);
            $table->boolean('is_active')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_providers');
    }
};
