<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    protected $fillable = ['title', 'description', 'order'];

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function gameItems(): HasMany
    {
        return $this->hasMany(GameItem::class);
    }

    public function gameScores(): HasMany
    {
        return $this->hasMany(GameScore::class);
    }
}
