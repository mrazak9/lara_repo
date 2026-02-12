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
        Schema::create('item_people', function (Blueprint $table) {
            $table->foreignUuid('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignUuid('person_id')->constrained('people')->cascadeOnDelete();
            $table->enum('role', ['author', 'advisor'])->default('author');
            $table->unsignedInteger('order')->default(1);
            $table->timestamps();

            $table->primary(['item_id', 'person_id', 'role']);
            $table->index(['item_id', 'role']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_people');
    }
};
