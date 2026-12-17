@php
    $isEdit = isset($workoutPlan);
    $exerciseValues = old('exercises');

    if (! is_array($exerciseValues)) {
        $exerciseValues = $isEdit
            ? $workoutPlan->exercises->map(fn ($exercise) => [
                'name' => $exercise->name,
                'day' => $exercise->day,
                'sets' => $exercise->sets,
                'reps' => $exercise->reps,
                'rest_seconds' => $exercise->rest_seconds,
            ])->values()->all()
            : [['name' => '', 'day' => 'Dag 1', 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]];
    }
@endphp

<x-layout :title="$isEdit ? 'Plan bewerken' : 'Nieuw plan'">
    <div class="mx-auto max-w-4xl">
        <a href="{{ $isEdit ? route('workout-plans.show', $workoutPlan) : route('home') }}" class="inline-flex items-center gap-2 text-sm text-stone-400 transition hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Terug
        </a>

        <div class="mt-4">
            <p class="text-sm font-medium text-lime-300">{{ $isEdit ? 'Plan aanpassen' : 'Nieuw workoutplan' }}</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-white">{{ $isEdit ? 'Bewerk je workoutplan' : 'Stel je workoutplan samen' }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-400">Vul je doel en trainingsgegevens in en voeg de oefeningen toe die bij jou passen. Zo maak je een plan dat je echt kunt volhouden.</p>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-2xl border border-rose-400/20 bg-rose-400/10 px-4 py-4 text-sm text-rose-200">
                <p class="font-semibold">Controleer de invoer:</p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-rose-200/90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('workout-plans.update', $workoutPlan) : route('workout-plans.store') }}" class="mt-8 space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <section class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-lime-400 text-sm font-bold text-stone-950">1</span>
                    <div>
                        <h2 class="text-lg font-semibold text-white">Plan details</h2>
                        <p class="text-sm text-stone-400">Geef je plan een naam en kies je doel.</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-medium text-stone-200">Naam van je plan <span class="text-lime-300">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name', $workoutPlan->name ?? '') }}" required maxlength="100" placeholder="Bijv. Full Body 3x per week" class="w-full rounded-2xl border border-white/10 bg-stone-950/50 px-4 py-3 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                        @error('name') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="goal" class="mb-2 block text-sm font-medium text-stone-200">Doel <span class="text-lime-300">*</span></label>
                        <input id="goal" name="goal" type="text" value="{{ old('goal', $workoutPlan->goal ?? '') }}" required maxlength="100" placeholder="Bijv. Kracht opbouwen" class="w-full rounded-2xl border border-white/10 bg-stone-950/50 px-4 py-3 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                        @error('goal') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="level" class="mb-2 block text-sm font-medium text-stone-200">Niveau <span class="text-lime-300">*</span></label>
                        <select id="level" name="level" required class="w-full rounded-2xl border border-white/10 bg-stone-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                            @foreach (['beginner' => 'Beginner', 'intermediate' => 'Gemiddeld', 'advanced' => 'Gevorderd'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('level', $workoutPlan->level ?? 'beginner') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('level') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="days_per_week" class="mb-2 block text-sm font-medium text-stone-200">Dagen per week <span class="text-lime-300">*</span></label>
                        <input id="days_per_week" name="days_per_week" type="number" min="1" max="7" value="{{ old('days_per_week', $workoutPlan->days_per_week ?? 3) }}" required class="w-full rounded-2xl border border-white/10 bg-stone-950/50 px-4 py-3 text-sm text-white outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                        @error('days_per_week') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="duration_minutes" class="mb-2 block text-sm font-medium text-stone-200">Duur per sessie (minuten)</label>
                        <input id="duration_minutes" name="duration_minutes" type="number" min="10" max="300" value="{{ old('duration_minutes', $workoutPlan->duration_minutes ?? '') }}" placeholder="Bijv. 45" class="w-full rounded-2xl border border-white/10 bg-stone-950/50 px-4 py-3 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                        @error('duration_minutes') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="notes" class="mb-2 block text-sm font-medium text-stone-200">Notities</label>
                        <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Bijv. focus op compound lifts, warming-up niet vergeten..." class="w-full rounded-2xl border border-white/10 bg-stone-950/50 px-4 py-3 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">{{ old('notes', $workoutPlan->notes ?? '') }}</textarea>
                        @error('notes') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-lime-400 text-sm font-bold text-stone-950">2</span>
                        <div>
                            <h2 class="text-lg font-semibold text-white">Oefeningen</h2>
                            <p class="text-sm text-stone-400">Voeg de oefeningen toe die je wilt doen.</p>
                        </div>
                    </div>
                    <button type="button" id="add-exercise" class="inline-flex items-center gap-2 self-start rounded-2xl border border-lime-400/30 bg-lime-400/10 px-4 py-2.5 text-sm font-semibold text-lime-200 transition hover:bg-lime-400/20">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Oefening toevoegen
                    </button>
                </div>
                @error('exercises') <p class="mt-4 text-sm text-rose-300">{{ $message }}</p> @enderror

                <div id="exercise-list" class="mt-6 space-y-4">
                    @foreach ($exerciseValues as $index => $exercise)
                        <div class="exercise-row rounded-2xl border border-white/10 bg-stone-950/40 p-4">
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-stone-300">Oefening <span class="exercise-number">{{ $index + 1 }}</span></p>
                                <button type="button" class="remove-exercise rounded-xl px-3 py-1.5 text-sm text-rose-300 transition hover:bg-rose-400/10">Verwijder</button>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                                <div class="lg:col-span-2">
                                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Oefening <span class="text-lime-300">*</span></label>
                                    <input name="exercises[{{ $index }}][name]" type="text" value="{{ $exercise['name'] ?? '' }}" required maxlength="100" placeholder="Bijv. Bench press" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Dag</label>
                                    <input name="exercises[{{ $index }}][day]" type="text" value="{{ $exercise['day'] ?? '' }}" maxlength="30" placeholder="Dag 1" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Sets <span class="text-lime-300">*</span></label>
                                    <input name="exercises[{{ $index }}][sets]" type="number" min="1" max="20" value="{{ $exercise['sets'] ?? 3 }}" required class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Reps <span class="text-lime-300">*</span></label>
                                    <input name="exercises[{{ $index }}][reps]" type="text" value="{{ $exercise['reps'] ?? '10' }}" required maxlength="30" placeholder="8-12" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                                </div>
                                <div class="lg:col-span-2">
                                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Rust (seconden)</label>
                                    <input name="exercises[{{ $index }}][rest_seconds]" type="number" min="0" max="600" value="{{ $exercise['rest_seconds'] ?? '' }}" placeholder="60" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ $isEdit ? route('workout-plans.show', $workoutPlan) : route('home') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/15 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/5">Annuleren</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-lime-400 px-6 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">
                    {{ $isEdit ? 'Wijzigingen opslaan' : 'Workoutplan opslaan' }}
                </button>
            </div>
        </form>
    </div>

    <template id="exercise-template">
        <div class="exercise-row rounded-2xl border border-white/10 bg-stone-950/40 p-4">
            <div class="mb-4 flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-stone-300">Oefening <span class="exercise-number"></span></p>
                <button type="button" class="remove-exercise rounded-xl px-3 py-1.5 text-sm text-rose-300 transition hover:bg-rose-400/10">Verwijder</button>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Oefening <span class="text-lime-300">*</span></label>
                    <input data-name="name" type="text" required maxlength="100" placeholder="Bijv. Squat" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                </div>
                <div>
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Dag</label>
                    <input data-name="day" type="text" maxlength="30" placeholder="Dag 1" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                </div>
                <div>
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Sets <span class="text-lime-300">*</span></label>
                    <input data-name="sets" type="number" min="1" max="20" value="3" required class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                </div>
                <div>
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Reps <span class="text-lime-300">*</span></label>
                    <input data-name="reps" type="text" value="10" required maxlength="30" placeholder="8-12" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wide text-stone-400">Rust (seconden)</label>
                    <input data-name="rest_seconds" type="number" min="0" max="600" placeholder="60" class="w-full rounded-xl border border-white/10 bg-stone-900/80 px-3 py-2.5 text-sm text-white placeholder:text-stone-500 outline-none transition focus:border-lime-400/60 focus:ring-2 focus:ring-lime-400/20">
                </div>
            </div>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('exercise-list');
            const template = document.getElementById('exercise-template');
            const addButton = document.getElementById('add-exercise');

            const renumber = () => {
                const rows = list.querySelectorAll('.exercise-row');
                rows.forEach((row, index) => {
                    row.querySelector('.exercise-number').textContent = index + 1;
                    row.querySelectorAll('[name], [data-name]').forEach((input) => {
                        const field = input.dataset.name || input.name.match(/\[([^\]]+)\]$/)[1];
                        input.name = `exercises[${index}][${field}]`;
                    });
                    const removeButton = row.querySelector('.remove-exercise');
                    removeButton.disabled = rows.length === 1;
                    removeButton.classList.toggle('opacity-40', rows.length === 1);
                    removeButton.classList.toggle('cursor-not-allowed', rows.length === 1);
                });
            };

            addButton.addEventListener('click', () => {
                const fragment = template.content.cloneNode(true);
                list.appendChild(fragment);
                renumber();
                list.lastElementChild.querySelector('input').focus();
            });

            list.addEventListener('click', (event) => {
                const button = event.target.closest('.remove-exercise');
                if (!button || list.querySelectorAll('.exercise-row').length === 1) {
                    return;
                }

                button.closest('.exercise-row').remove();
                renumber();
            });

            renumber();
        });
    </script>
</x-layout>
