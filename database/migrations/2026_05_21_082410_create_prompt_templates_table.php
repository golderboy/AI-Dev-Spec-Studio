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
        Schema::create('prompt_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('prompt_type');
            $table->string('filename');
            $table->longText('content');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('prompt_type');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompt_templates');
    }
};
