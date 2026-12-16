<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exercise extends Model
{
    /** @var list<string> */
    protected $fillable = ['name', 'muscle_group', 'equipment', 'instructions'];

    public function routines(): BelongsToMany
    {
        return $this->belongsToMany(Routine::class, 'routine_exercise')
            ->withPivot(['sets', 'reps', 'rest_seconds', 'position'])
            ->withTimestamps();
    }
}