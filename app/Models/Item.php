<?php

namespace App\Models;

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
        'unit_id',
        'status',
        'visibility',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'metadata_jsonb' => 'array',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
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
}
