<?php

namespace App\Models;

use App\Enums\WorkflowState;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'slug',
        'title',
        'abstract',
        'issued_at',
        'language',
        'metadata_jsonb',
        'search_document',
        'unit_id',
        'owner_user_id',
        'workflow_state',
        'submitted_at',
        'published_at',
        'withdrawn_at',
        'is_slug_locked',
        'status',
        'visibility',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'metadata_jsonb' => 'array',
        'workflow_state' => WorkflowState::class,
        'submitted_at' => 'datetime',
        'published_at' => 'datetime',
        'withdrawn_at' => 'datetime',
        'is_slug_locked' => 'boolean',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'item_people')
            ->withPivot(['role', 'order'])
            ->withTimestamps();
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'item_subjects')
            ->withTimestamps();
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ItemReview::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ItemActivityLog::class);
    }
}
