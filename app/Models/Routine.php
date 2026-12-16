<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Routine extends Model
{
    /** @var list<string> */
    protected $fillable = 
    ['user_id', 'name', 'description', 'difficulty', 'location', 'is_public', 'is_template'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['is_public' => 'boolean', 'is_template' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(Exercise::class, 'routine_exercise')
            ->withPivot(['sets', 'reps', 'rest_seconds', 'position'])
            ->withTimestamps()
            ->orderByPivot('position');
    }

    public function workoutSessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }
}