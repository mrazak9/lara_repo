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
        Schema::table('items', function (Blueprint $table) {
            $table->text('search_document')->nullable()->after('metadata_jsonb');
        });

        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement(
                "CREATE INDEX IF NOT EXISTS items_search_document_fts_idx
                ON items
                USING GIN (to_tsvector('simple', coalesce(search_document,'')))"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS items_search_document_fts_idx');
        }

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('search_document');
        });
    }
};
