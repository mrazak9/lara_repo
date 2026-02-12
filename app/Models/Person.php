<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Person extends Model
{
    use HasFactory;
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'slug',
        'identifiers',
    ];

    protected $casts = [
        'identifiers' => 'array',
    ];

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'item_people')
            ->withPivot(['role', 'order'])
            ->withTimestamps();
    }
}
