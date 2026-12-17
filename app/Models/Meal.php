<?php

namespace App\Models;

use Database\Factories\MealFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $type
 * @property Carbon $eaten_on
 * @property int|null $calories
 * @property float|null $protein
 * @property float|null $carbs
 * @property float|null $fat
 * @property string|null $notes
 * @property-read User $user
 */
class Meal extends Model
{
    /** @use HasFactory<MealFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'eaten_on',
        'calories',
        'protein',
        'carbs',
        'fat',
        'notes',
    ];

    protected $casts = [
        'eaten_on' => 'date',
        'protein' => 'float',
        'carbs' => 'float',
        'fat' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function ownedBy(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }
}
