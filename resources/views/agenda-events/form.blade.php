@php
    $isEditing = isset($agendaEvent);
    $action = $isEditing ? route('agenda-events.update', $agendaEvent) : route('agenda-events.store');
@endphp

<x-layout :title="$isEditing ? 'Afspraak bewerken' : 'Nieuwe afspraak'">
    <div class="mx-auto max-w-2xl rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Agenda</p>
        <h1 class="mt-3 text-2xl font-semibold text-white">{{ $isEditing ? 'Afspraak bewerken' : 'Nieuwe training plannen' }}</h1>

        <form method="POST" action="{{ $action }}" class="mt-8 space-y-5">
            @csrf
            @if ($isEditing) @method('PUT') @endif
            <div>
                <label for="title" class="block text-sm font-medium text-stone-200">Titel</label>
                <input id="title" name="title" type="text" value="{{ old('title', $agendaEvent->title ?? '') }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('title') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="scheduled_at" class="block text-sm font-medium text-stone-200">Datum en tijd</label>
                <input id="scheduled_at" name="scheduled_at" type="datetime-local" value="{{ old('scheduled_at', isset($agendaEvent) ? $agendaEvent->scheduled_at->format('Y-m-d\TH:i') : '') }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('scheduled_at') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="workout_plan_id" class="block text-sm font-medium text-stone-200">Workoutplan (optioneel)</label>
                <select id="workout_plan_id" name="workout_plan_id" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                    <option value="">Geen plan</option>
                    @foreach ($workoutPlans as $workoutPlan)
                        <option value="{{ $workoutPlan->id }}" @selected(old('workout_plan_id', $agendaEvent->workout_plan_id ?? '') == $workoutPlan->id)>{{ $workoutPlan->name }}</option>
                    @endforeach
                </select>
                @error('workout_plan_id') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="duration_minutes" class="block text-sm font-medium text-stone-200">Duur in minuten (optioneel)</label>
                <input id="duration_minutes" name="duration_minutes" type="number" min="10" max="300" value="{{ old('duration_minutes', $agendaEvent->duration_minutes ?? '') }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('duration_minutes') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="notes" class="block text-sm font-medium text-stone-200">Notities (optioneel)</label>
                <textarea id="notes" name="notes" rows="3" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">{{ old('notes', $agendaEvent->notes ?? '') }}</textarea>
                @error('notes') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">{{ $isEditing ? 'Afspraak bijwerken' : 'Afspraak toevoegen' }}</button>
                <a href="{{ route('agenda-events.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-medium text-stone-300 transition hover:bg-white/5">Annuleren</a>
            </div>
        </form>
    </div>
</x-layout>
