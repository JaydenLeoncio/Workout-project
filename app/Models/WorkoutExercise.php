<?php

namespace App\Models;

use Database\Factories\WorkoutExerciseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutExercise extends Model
{
    /** @use HasFactory<WorkoutExerciseFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'workout_plan_id',
        'name',
        'day',
        'sets',
        'reps',
        'rest_seconds',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sets' => 'integer',
            'rest_seconds' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<WorkoutPlan, $this>
     */
    public function workoutPlan(): BelongsTo
    {
        return $this->belongsTo(WorkoutPlan::class);
    }
}
