<?php

namespace App\Models;

use Database\Factories\AgendaEventFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $workout_plan_id
 * @property string $title
 * @property Carbon $scheduled_at
 * @property int|null $duration_minutes
 * @property string|null $notes
 * @property-read User $user
 * @property-read WorkoutPlan|null $workoutPlan
 */
class AgendaEvent extends Model
{
    /** @use HasFactory<AgendaEventFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'workout_plan_id',
        'title',
        'scheduled_at',
        'duration_minutes',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workoutPlan(): BelongsTo
    {
        return $this->belongsTo(WorkoutPlan::class);
    }

    #[Scope]
    protected function ownedBy(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }
}
