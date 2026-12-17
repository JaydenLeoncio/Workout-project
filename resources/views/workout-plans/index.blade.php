<x-layout title="Overzicht">
    <section class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-lime-400/20 via-white/[0.04] to-emerald-400/10 p-6 sm:p-8">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-lime-400/10 blur-2xl"></div>
        <div class="relative grid gap-8 lg:grid-cols-[1.3fr_0.9fr] lg:items-end">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-lime-400/30 bg-lime-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-lime-300"></span>
                    Jouw persoonlijke homescreen
                </p>
                <h1 class="mt-4 max-w-2xl text-3xl font-semibold tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Train slimmer.<br><span class="text-lime-300">Bouw het plan dat bij jou past.</span>
                </h1>
                <p class="mt-4 max-w-xl text-sm leading-7 text-stone-300 sm:text-base">
                    Stel je eigen workoutplan samen op basis van je doelen. Kies je oefeningen, sets en reps — en houd je training overzichtelijk op één plek.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('workout-plans.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">
                        Nieuw workoutplan
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="#mijn-plannen" class="inline-flex items-center gap-2 rounded-2xl border border-white/15 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/5">
                        Bekijk mijn plannen
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-white/10 bg-stone-950/40 p-4">
                    <p class="text-xs uppercase tracking-wide text-stone-400">Plannen</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['totalPlans'] }}</p>
                    <p class="mt-1 text-xs text-stone-400">opgebouwd</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-stone-950/40 p-4">
                    <p class="text-xs uppercase tracking-wide text-stone-400">Oefeningen</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['totalExercises'] }}</p>
                    <p class="mt-1 text-xs text-stone-400">in totaal</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-stone-950/40 p-4">
                    <p class="text-xs uppercase tracking-wide text-stone-400">Gem. dagen/week</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['avgDays'] }}</p>
                    <p class="mt-1 text-xs text-stone-400">trainingsfrequentie</p>
                </div>
                <div class="rounded-2xl border border-lime-400/20 bg-lime-400/10 p-4">
                    <p class="text-xs uppercase tracking-wide text-lime-200/80">Huidige focus</p>
                    <p class="mt-2 text-lg font-semibold leading-snug text-lime-100">{{ $stats['activeGoal'] }}</p>
                    <p class="mt-1 text-xs text-lime-200/70">jouw doel</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-8 grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-lime-400/15 text-lime-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
            <h2 class="mt-4 font-semibold text-white">Persoonlijk doel</h2>
            <p class="mt-2 text-sm leading-6 text-stone-400">Kies een doel zoals kracht, spieren opbouwen of conditie en stem je plan daarop af.</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-lime-400/15 text-lime-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/></svg>
            </div>
            <h2 class="mt-4 font-semibold text-white">Zelf samenstellen</h2>
            <p class="mt-2 text-sm leading-6 text-stone-400">Voeg oefeningen toe met sets, reps en rusttijd. Jij bepaalt hoe je training eruitziet.</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-lime-400/15 text-lime-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/></svg>
            </div>
            <h2 class="mt-4 font-semibold text-white">Overzicht bewaren</h2>
            <p class="mt-2 text-sm leading-6 text-stone-400">Al je plannen op één plek, zodat je precies weet wat je vandaag gaat doen.</p>
        </div>
    </section>

    <section id="mijn-plannen" class="mt-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-lime-300">Mijn plannen</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight text-white">Jouw workoutplannen</h2>
                <p class="mt-2 text-sm text-stone-400">Beheer je plannen en pas ze aan wanneer je doelen veranderen.</p>
            </div>
            <a href="{{ route('workout-plans.create') }}" class="inline-flex items-center gap-2 self-start rounded-2xl border border-white/15 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-white/5">
                + Plan toevoegen
            </a>
        </div>

        @if ($workoutPlans->isEmpty())
            <div class="mt-6 rounded-3xl border border-dashed border-white/15 bg-white/[0.03] p-10 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-lime-400/10 text-lime-300">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-white">Nog geen workoutplan</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-stone-400">Begin met je eerste plan. Voeg oefeningen toe en maak een schema dat past bij jouw doel.</p>
                <a href="{{ route('workout-plans.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">
                    Maak je eerste plan
                </a>
            </div>
        @else
            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($workoutPlans as $plan)
                    <article class="group flex h-full flex-col rounded-3xl border border-white/10 bg-white/[0.04] p-5 transition hover:border-lime-400/30 hover:bg-white/[0.06]">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-lime-300">{{ $plan->goal }}</p>
                                <h3 class="mt-2 text-xl font-semibold text-white">{{ $plan->name }}</h3>
                            </div>
                            <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-stone-300">
                                {{ ucfirst($plan->level) }}
                            </span>
                        </div>

                        <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                            <div class="rounded-xl bg-stone-950/40 px-2 py-3">
                                <p class="text-lg font-semibold text-white">{{ $plan->days_per_week }}</p>
                                <p class="text-[11px] text-stone-400">dagen/wk</p>
                            </div>
                            <div class="rounded-xl bg-stone-950/40 px-2 py-3">
                                <p class="text-lg font-semibold text-white">{{ $plan->exercises_count }}</p>
                                <p class="text-[11px] text-stone-400">oefeningen</p>
                            </div>
                            <div class="rounded-xl bg-stone-950/40 px-2 py-3">
                                <p class="text-lg font-semibold text-white">{{ $plan->duration_minutes ? $plan->duration_minutes.'m' : '—' }}</p>
                                <p class="text-[11px] text-stone-400">duur</p>
                            </div>
                        </div>

                        @if ($plan->notes)
                            <p class="mt-4 line-clamp-2 text-sm leading-6 text-stone-400">{{ $plan->notes }}</p>
                        @else
                            <p class="mt-4 text-sm leading-6 text-stone-500">Geen notities toegevoegd.</p>
                        @endif

                        <div class="mt-6 flex items-center justify-between gap-3 border-t border-white/10 pt-4">
                            <a href="{{ route('workout-plans.show', $plan) }}" class="text-sm font-semibold text-lime-300 transition hover:text-lime-200">
                                Bekijk plan &rarr;
                            </a>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('workout-plans.edit', $plan) }}" class="rounded-xl px-3 py-2 text-sm text-stone-300 transition hover:bg-white/5 hover:text-white">Bewerk</a>
                                <form method="POST" action="{{ route('workout-plans.destroy', $plan) }}" onsubmit="return confirm('Weet je zeker dat je dit workoutplan wilt verwijderen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl px-3 py-2 text-sm text-rose-300 transition hover:bg-rose-400/10">Verwijder</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layout>
