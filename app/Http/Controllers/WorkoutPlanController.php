<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkoutPlanRequest;
use App\Http\Requests\UpdateWorkoutPlanRequest;
use App\Models\WorkoutPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WorkoutPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $userId = Auth::id();

        if ($userId === null) {
            return view('welcome');
        }

        $workoutPlans = WorkoutPlan::query()
            ->ownedBy($userId)
            ->withCount('exercises')
            ->latest()
            ->get();

        $stats = [
            'totalPlans' => $workoutPlans->count(),
            'totalExercises' => (int) $workoutPlans->sum('exercises_count'),
            'activeGoal' => $workoutPlans->first()?->goal ?? 'Kies je focus',
            'avgDays' => $workoutPlans->count() > 0
                ? round((float) $workoutPlans->avg('days_per_week'), 1)
                : 0,
        ];

        return view('workout-plans.index', [
            'workoutPlans' => $workoutPlans,
            'stats' => $stats,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('workout-plans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWorkoutPlanRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $exercises = $validated['exercises'];
        unset($validated['exercises']);

        $workoutPlan = Auth::user()->workoutPlans()->create($validated);

        foreach (array_values($exercises) as $index => $exercise) {
            $workoutPlan->exercises()->create([
                'name' => $exercise['name'],
                'day' => $exercise['day'] ?? null,
                'sets' => $exercise['sets'],
                'reps' => $exercise['reps'],
                'rest_seconds' => $exercise['rest_seconds'] ?? null,
                'sort_order' => $index,
            ]);
        }

        return redirect()
            ->route('workout-plans.show', $workoutPlan)
            ->with('status', 'Workoutplan opgeslagen in je account.');
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkoutPlan $workoutPlan): View
    {
        $this->authorizeOwnership($workoutPlan);
        $workoutPlan->load('exercises');

        return view('workout-plans.show', [
            'workoutPlan' => $workoutPlan,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkoutPlan $workoutPlan): View
    {
        $this->authorizeOwnership($workoutPlan);
        $workoutPlan->load('exercises');

        return view('workout-plans.edit', [
            'workoutPlan' => $workoutPlan,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWorkoutPlanRequest $request, WorkoutPlan $workoutPlan): RedirectResponse
    {
        $this->authorizeOwnership($workoutPlan);

        $validated = $request->validated();
        $exercises = $validated['exercises'];
        unset($validated['exercises']);

        $workoutPlan->update($validated);
        $workoutPlan->exercises()->delete();

        foreach (array_values($exercises) as $index => $exercise) {
            $workoutPlan->exercises()->create([
                'name' => $exercise['name'],
                'day' => $exercise['day'] ?? null,
                'sets' => $exercise['sets'],
                'reps' => $exercise['reps'],
                'rest_seconds' => $exercise['rest_seconds'] ?? null,
                'sort_order' => $index,
            ]);
        }

        return redirect()
            ->route('workout-plans.show', $workoutPlan)
            ->with('status', 'Workoutplan bijgewerkt.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkoutPlan $workoutPlan): RedirectResponse
    {
        $this->authorizeOwnership($workoutPlan);
        $workoutPlan->delete();

        return redirect()
            ->route('workout-plans.index')
            ->with('status', 'Workoutplan verwijderd.');
    }

    private function authorizeOwnership(WorkoutPlan $workoutPlan): void
    {
        abort_unless($workoutPlan->user_id === Auth::id(), 403);
    }
}
