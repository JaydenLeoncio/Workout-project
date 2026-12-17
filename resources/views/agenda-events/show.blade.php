<x-layout :title="$agendaEvent->title">
    <div class="mx-auto max-w-2xl rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Agenda</p>
        <h1 class="mt-3 text-2xl font-semibold text-white">{{ $agendaEvent->title }}</h1>

        <dl class="mt-8 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Datum en tijd</dt>
                <dd class="mt-2 text-sm text-white">{{ $agendaEvent->scheduled_at->locale('nl')->translatedFormat('D d F Y · H:i') }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Duur</dt>
                <dd class="mt-2 text-sm text-white">{{ $agendaEvent->duration_minutes ? $agendaEvent->duration_minutes.' minuten' : 'Niet opgegeven' }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4 sm:col-span-2">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Workoutplan</dt>
                <dd class="mt-2 text-sm text-white">{{ $agendaEvent->workoutPlan?->name ?? 'Geen gekoppeld plan' }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4 sm:col-span-2">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Notities</dt>
                <dd class="mt-2 text-sm leading-6 text-white">{{ $agendaEvent->notes ?? 'Geen notities.' }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('agenda-events.edit', $agendaEvent) }}" class="rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">Bewerk afspraak</a>
            <a href="{{ route('agenda-events.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-medium text-stone-300 transition hover:bg-white/5">Terug naar agenda</a>
        </div>
    </div>
</x-layout>
