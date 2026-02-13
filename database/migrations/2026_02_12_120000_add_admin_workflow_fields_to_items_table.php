<?php

use App\Enums\WorkflowState;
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
        Schema::table('items', function (Blueprint $table) {
            $table->foreignId('owner_user_id')
                ->nullable()
                ->after('unit_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->string('workflow_state', 32)
                ->default(WorkflowState::Draft->value)
                ->after('owner_user_id');
            $table->timestamp('submitted_at')->nullable()->after('workflow_state');
            $table->timestamp('published_at')->nullable()->after('submitted_at');
            $table->timestamp('withdrawn_at')->nullable()->after('published_at');
            $table->boolean('is_slug_locked')->default(false)->after('withdrawn_at');

            $table->index('owner_user_id');
            $table->index('workflow_state');
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['owner_user_id']);
            $table->dropIndex(['workflow_state']);
            $table->dropIndex(['published_at']);
            $table->dropConstrainedForeignId('owner_user_id');
            $table->dropColumn([
                'workflow_state',
                'submitted_at',
                'published_at',
                'withdrawn_at',
                'is_slug_locked',
            ]);
        });
    }
};
