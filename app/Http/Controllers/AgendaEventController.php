<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAgendaEventRequest;
use App\Http\Requests\UpdateAgendaEventRequest;
use App\Models\AgendaEvent;
use App\Models\WorkoutPlan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AgendaEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $agendaEvents = Auth::user()->agendaEvents()
            ->with('workoutPlan')
            ->orderBy('scheduled_at')
            ->get();

        $workoutPlans = WorkoutPlan::query()
            ->ownedBy(Auth::id())
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('agenda-events.index', [
            'agendaEvents' => $agendaEvents,
            'workoutPlans' => $workoutPlans,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('agenda-events.create', [
            'workoutPlans' => $this->workoutPlansForSelection(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAgendaEventRequest $request): RedirectResponse
    {
        Auth::user()->agendaEvents()->create($request->validated());

        return redirect()->route('agenda-events.index')->with('status', 'Afspraak toegevoegd aan je agenda.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AgendaEvent $agendaEvent): View
    {
        $this->authorizeOwnership($agendaEvent);

        return view('agenda-events.show', [
            'agendaEvent' => $agendaEvent->load('workoutPlan'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AgendaEvent $agendaEvent): View
    {
        $this->authorizeOwnership($agendaEvent);

        return view('agenda-events.edit', [
            'agendaEvent' => $agendaEvent,
            'workoutPlans' => $this->workoutPlansForSelection(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAgendaEventRequest $request, AgendaEvent $agendaEvent): RedirectResponse
    {
        $this->authorizeOwnership($agendaEvent);
        $agendaEvent->update($request->validated());

        return redirect()->route('agenda-events.index')->with('status', 'Afspraak bijgewerkt.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AgendaEvent $agendaEvent): RedirectResponse
    {
        $this->authorizeOwnership($agendaEvent);
        $agendaEvent->delete();

        return redirect()->route('agenda-events.index')->with('status', 'Afspraak verwijderd.');
    }

    /**
     * @return Collection<int, WorkoutPlan>
     */
    private function workoutPlansForSelection(): Collection
    {
        return WorkoutPlan::query()
            ->ownedBy(Auth::id())
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function authorizeOwnership(AgendaEvent $agendaEvent): void
    {
        abort_unless($agendaEvent->user_id === Auth::id(), 403);
    }
}
