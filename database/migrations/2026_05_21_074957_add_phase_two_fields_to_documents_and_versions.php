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
        Schema::table('documents', function (Blueprint $table) {
            $table->string('status')->default('Draft')->after('content');
            $table->index('status');
        });

        Schema::table('document_versions', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->after('document_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('Draft')->after('content');
            $table->index('document_id');
            $table->index('project_id');
            $table->unique(['document_id', 'version_number']);
        });

        DB::table('document_versions')
            ->orderBy('id')
            ->each(function (object $version): void {
                $document = DB::table('documents')->find($version->document_id);

                if ($document) {
                    DB::table('document_versions')
                        ->where('id', $version->id)
                        ->update([
                            'project_id' => $document->project_id,
                            'status' => $document->status,
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_versions', function (Blueprint $table) {
            $table->dropUnique(['document_id', 'version_number']);
            $table->dropIndex(['document_id']);
            $table->dropIndex(['project_id']);
            $table->dropConstrainedForeignId('project_id');
            $table->dropColumn('status');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
