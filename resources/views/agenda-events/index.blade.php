<x-layout title="Agenda">
    <section class="rounded-3xl border border-white/10 bg-gradient-to-br from-lime-400/15 via-white/[0.04] to-emerald-400/10 p-6 sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Mijn agenda</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-white">Plan je trainingen</h1>
                <p class="mt-3 max-w-xl text-sm leading-7 text-stone-300">Zet je workouts op de kalender en koppel ze eventueel aan een workoutplan uit je account.</p>
            </div>
            <a href="{{ route('agenda-events.create') }}" class="inline-flex items-center gap-2 self-start rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">+ Afspraak toevoegen</a>
        </div>
    </section>

    @if ($agendaEvents->isEmpty())
        <div class="mt-8 rounded-3xl border border-dashed border-white/15 bg-white/[0.03] p-10 text-center">
            <h2 class="text-lg font-semibold text-white">Je agenda is nog leeg</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-stone-400">Voeg je eerste training toe en krijg een duidelijk overzicht van je geplande weken.</p>
        </div>
    @else
        <div class="mt-8 space-y-3">
            @foreach ($agendaEvents as $agendaEvent)
                <article class="flex flex-col gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-lime-200">{{ $agendaEvent->scheduled_at->locale('nl')->translatedFormat('D d F Y · H:i') }}</p>
                        <h2 class="mt-1 text-lg font-semibold text-white">{{ $agendaEvent->title }}</h2>
                        <p class="mt-1 text-sm text-stone-400">
                            {{ $agendaEvent->workoutPlan?->name ?? 'Geen gekoppeld plan' }}
                            @if ($agendaEvent->duration_minutes) · {{ $agendaEvent->duration_minutes }} minuten @endif
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('agenda-events.edit', $agendaEvent) }}" class="rounded-xl px-3 py-2 text-sm text-stone-300 transition hover:bg-white/5 hover:text-white">Bewerk</a>
                        <form method="POST" action="{{ route('agenda-events.destroy', $agendaEvent) }}" onsubmit="return confirm('Weet je zeker dat je deze afspraak wilt verwijderen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl px-3 py-2 text-sm text-rose-300 transition hover:bg-rose-400/10">Verwijder</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-layout>
