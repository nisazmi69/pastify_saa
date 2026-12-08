<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = ['name', 'academic_year'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'class_id');
    }
}
