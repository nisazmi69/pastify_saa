<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = [
        'chapter_id',
        'title',
        'duration_min',
        'created_by',
    ];

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    /**
     * Relasi many-to-many Quiz dengan User melalui tabel pivot attempts.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'attempts')
            ->withPivot('score', 'started_at', 'finished_at')
            ->withTimestamps();
    }
}
