<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMealRequest;
use App\Http\Requests\UpdateMealRequest;
use App\Models\Meal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $meals = Auth::user()->meals()
            ->latest('eaten_on')
            ->latest('id')
            ->get();

        return view('meals.index', ['meals' => $meals]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('meals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMealRequest $request): RedirectResponse
    {
        Auth::user()->meals()->create($request->validated());

        return redirect()->route('meals.index')->with('status', 'Maaltijd opgeslagen.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meal $meal): View
    {
        $this->authorizeOwnership($meal);

        return view('meals.show', ['meal' => $meal]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meal $meal): View
    {
        $this->authorizeOwnership($meal);

        return view('meals.edit', ['meal' => $meal]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMealRequest $request, Meal $meal): RedirectResponse
    {
        $this->authorizeOwnership($meal);
        $meal->update($request->validated());

        return redirect()->route('meals.index')->with('status', 'Maaltijd bijgewerkt.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meal $meal): RedirectResponse
    {
        $this->authorizeOwnership($meal);
        $meal->delete();

        return redirect()->route('meals.index')->with('status', 'Maaltijd verwijderd.');
    }

    private function authorizeOwnership(Meal $meal): void
    {
        abort_unless($meal->user_id === Auth::id(), 403);
    }
}
