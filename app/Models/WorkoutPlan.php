<?php

namespace App\Models;

use Database\Factories\WorkoutPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $goal
 * @property string $level
 * @property int $days_per_week
 * @property int $duration_minutes
 * @property string|null $notes
 * @property-read User $user
 * @property-read Collection<int, WorkoutExercise> $exercises
 */
class WorkoutPlan extends Model
{
    /** @use HasFactory<WorkoutPlanFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'goal',
        'level',
        'days_per_week',
        'duration_minutes',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(WorkoutExercise::class);
    }

    #[Scope]
    protected function ownedBy(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }
}
