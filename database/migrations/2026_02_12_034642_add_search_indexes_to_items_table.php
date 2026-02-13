<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');

        DB::statement(
            "CREATE INDEX IF NOT EXISTS items_search_fts_idx
            ON items
            USING GIN (
                to_tsvector(
                    'simple',
                    coalesce(title,'') || ' ' || coalesce(abstract,'') || ' ' || coalesce(metadata_jsonb->>'keywords','')
                )
            )"
        );

        DB::statement('CREATE INDEX IF NOT EXISTS items_title_trgm_idx ON items USING GIN (title gin_trgm_ops)');
        DB::statement('CREATE INDEX IF NOT EXISTS items_abstract_trgm_idx ON items USING GIN (abstract gin_trgm_ops)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS items_search_fts_idx');
        DB::statement('DROP INDEX IF EXISTS items_title_trgm_idx');
        DB::statement('DROP INDEX IF EXISTS items_abstract_trgm_idx');
    }
};
