@php
    $isEditing = isset($meal);
    $action = $isEditing ? route('meals.update', $meal) : route('meals.store');
@endphp

<x-layout :title="$isEditing ? 'Maaltijd bewerken' : 'Nieuwe maaltijd'">
    <div class="mx-auto max-w-2xl rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Voeding</p>
        <h1 class="mt-3 text-2xl font-semibold text-white">{{ $isEditing ? 'Maaltijd bewerken' : 'Nieuwe maaltijd toevoegen' }}</h1>

        <form method="POST" action="{{ $action }}" class="mt-8 grid gap-5 sm:grid-cols-2">
            @csrf
            @if ($isEditing) @method('PUT') @endif
            <div class="sm:col-span-2">
                <label for="name" class="block text-sm font-medium text-stone-200">Naam</label>
                <input id="name" name="name" type="text" value="{{ old('name', $meal->name ?? '') }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('name') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="type" class="block text-sm font-medium text-stone-200">Type</label>
                <select id="type" name="type" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                    @foreach (['Ontbijt', 'Lunch', 'Diner', 'Snack'] as $type)
                        <option value="{{ $type }}" @selected(old('type', $meal->type ?? '') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                @error('type') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="eaten_on" class="block text-sm font-medium text-stone-200">Datum</label>
                <input id="eaten_on" name="eaten_on" type="date" value="{{ old('eaten_on', $meal->eaten_on?->toDateString() ?? today()->toDateString()) }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('eaten_on') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="calories" class="block text-sm font-medium text-stone-200">Calories</label>
                <input id="calories" name="calories" type="number" min="0" max="10000" value="{{ old('calories', $meal->calories ?? '') }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('calories') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="protein" class="block text-sm font-medium text-stone-200">Eiwitten (g)</label>
                <input id="protein" name="protein" type="number" step="0.1" min="0" max="500" value="{{ old('protein', $meal->protein ?? '') }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('protein') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="carbs" class="block text-sm font-medium text-stone-200">Koolhydraten (g)</label>
                <input id="carbs" name="carbs" type="number" step="0.1" min="0" max="1000" value="{{ old('carbs', $meal->carbs ?? '') }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('carbs') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="fat" class="block text-sm font-medium text-stone-200">Vetten (g)</label>
                <input id="fat" name="fat" type="number" step="0.1" min="0" max="500" value="{{ old('fat', $meal->fat ?? '') }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('fat') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="notes" class="block text-sm font-medium text-stone-200">Notities (optioneel)</label>
                <textarea id="notes" name="notes" rows="3" class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">{{ old('notes', $meal->notes ?? '') }}</textarea>
                @error('notes') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap gap-3 sm:col-span-2">
                <button type="submit" class="rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">{{ $isEditing ? 'Maaltijd bijwerken' : 'Maaltijd toevoegen' }}</button>
                <a href="{{ route('meals.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-medium text-stone-300 transition hover:bg-white/5">Annuleren</a>
            </div>
        </form>
    </div>
</x-layout>
