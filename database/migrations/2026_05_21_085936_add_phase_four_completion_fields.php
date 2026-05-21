<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ai_sessions', function (Blueprint $table) {
            $table->string('session_type')->nullable()->after('title');
        });

        Schema::table('ai_runs', function (Blueprint $table) {
            $table->string('model')->nullable()->after('mode');
            $table->longText('input_prompt')->nullable()->after('model');
            $table->longText('output_response')->nullable()->after('response_content');
            $table->unsignedInteger('input_tokens')->nullable()->after('output_response');
            $table->unsignedInteger('output_tokens')->nullable()->after('input_tokens');
        });

        Schema::table('project_notes', function (Blueprint $table) {
            $table->string('source_type')->nullable()->after('content');
            $table->unsignedBigInteger('source_id')->nullable()->after('source_type');
        });

        DB::table('ai_sessions')->update(['session_type' => DB::raw('mode')]);
        DB::table('ai_runs')->update([
            'input_prompt' => DB::raw('prompt_preview'),
            'output_response' => DB::raw('response_content'),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_notes', function (Blueprint $table) {
            $table->dropColumn(['source_type', 'source_id']);
        });

        Schema::table('ai_runs', function (Blueprint $table) {
            $table->dropColumn(['model', 'input_prompt', 'output_response', 'input_tokens', 'output_tokens']);
        });

        Schema::table('ai_sessions', function (Blueprint $table) {
            $table->dropColumn('session_type');
        });
    }
};
