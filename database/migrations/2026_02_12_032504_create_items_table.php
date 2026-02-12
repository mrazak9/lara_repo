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
        Schema::create('items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->date('issued_at')->nullable();
            $table->string('language', 16)->nullable();
            $table->jsonb('metadata_jsonb')->nullable();
            $table->uuid('unit_id')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->enum('visibility', ['public', 'private'])->default('private');
            $table->timestamps();

            $table->index('issued_at');
            $table->index('unit_id');
            $table->index(['status', 'visibility']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
