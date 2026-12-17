<x-layout :title="$workoutPlan->name">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-stone-400 transition hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Terug naar overzicht
        </a>

        <div class="mt-4 flex flex-col gap-5 rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-sm font-medium text-lime-300">{{ $workoutPlan->goal }}</p>
                <h1 class="mt-1 text-3xl font-semibold tracking-tight text-white">{{ $workoutPlan->name }}</h1>
                <div class="mt-4 flex flex-wrap gap-2 text-sm">
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-stone-200">{{ ucfirst($workoutPlan->level) }}</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-stone-200">{{ $workoutPlan->days_per_week }} dagen per week</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-stone-200">{{ $workoutPlan->duration_minutes ? $workoutPlan->duration_minutes.' minuten' : 'Duur flexibel' }}</span>
                </div>
                @if ($workoutPlan->notes)
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-stone-300">{{ $workoutPlan->notes }}</p>
                @endif
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ route('workout-plans.edit', $workoutPlan) }}" class="inline-flex items-center justify-center rounded-2xl border border-white/15 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/5">Bewerk</a>
                <form method="POST" action="{{ route('workout-plans.destroy', $workoutPlan) }}" onsubmit="return confirm('Weet je zeker dat je dit workoutplan wilt verwijderen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl border border-rose-400/20 bg-rose-400/10 px-4 py-2.5 text-sm font-semibold text-rose-200 transition hover:bg-rose-400/20">Verwijder</button>
                </form>
            </div>
        </div>

        <section class="mt-8">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-white">Oefeningen</h2>
                    <p class="mt-1 text-sm text-stone-400">{{ $workoutPlan->exercises->count() }} oefeningen in dit plan.</p>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04]">
                <div class="hidden grid-cols-[1.4fr_0.8fr_0.5fr_0.6fr_0.7fr] gap-4 border-b border-white/10 px-5 py-3 text-xs font-semibold uppercase tracking-wide text-stone-400 md:grid">
                    <span>Oefening</span>
                    <span>Dag</span>
                    <span>Sets</span>
                    <span>Reps</span>
                    <span>Rust</span>
                </div>
                <div class="divide-y divide-white/10">
                    @foreach ($workoutPlan->exercises as $exercise)
                        <div class="grid gap-3 px-5 py-4 md:grid-cols-[1.4fr_0.8fr_0.5fr_0.6fr_0.7fr] md:items-center md:gap-4">
                            <div>
                                <p class="font-medium text-white">{{ $exercise->name }}</p>
                                <p class="mt-1 text-xs text-stone-500 md:hidden">{{ $exercise->day ?: 'Geen dag' }} · {{ $exercise->sets }} sets · {{ $exercise->reps }} reps · {{ $exercise->rest_seconds ? $exercise->rest_seconds.'s rust' : 'rust flexibel' }}</p>
                            </div>
                            <p class="hidden text-sm text-stone-300 md:block">{{ $exercise->day ?: '—' }}</p>
                            <p class="hidden text-sm text-stone-300 md:block">{{ $exercise->sets }}</p>
                            <p class="hidden text-sm text-stone-300 md:block">{{ $exercise->reps }}</p>
                            <p class="hidden text-sm text-stone-300 md:block">{{ $exercise->rest_seconds ? $exercise->rest_seconds.' sec' : '—' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-layout>
