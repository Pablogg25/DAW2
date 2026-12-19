<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(key: 'referencia')]
#[Fillable('title', 'price')]
class Course extends Model
{
    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public  function isHighDemand(): bool
    {
        return $this->enrollments()->count() > 4;
    }
}
