<x-layout :title="$meal->name">
    <div class="mx-auto max-w-2xl rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Voeding</p>
        <h1 class="mt-3 text-2xl font-semibold text-white">{{ $meal->name }}</h1>

        <dl class="mt-8 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Type</dt>
                <dd class="mt-2 text-sm text-white">{{ $meal->type }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Datum</dt>
                <dd class="mt-2 text-sm text-white">{{ $meal->eaten_on->locale('nl')->translatedFormat('D d F Y') }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Calories</dt>
                <dd class="mt-2 text-sm text-white">{{ $meal->calories ?? 'Niet opgegeven' }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Eiwitten</dt>
                <dd class="mt-2 text-sm text-white">{{ $meal->protein ? $meal->protein.' g' : 'Niet opgegeven' }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Koolhydraten</dt>
                <dd class="mt-2 text-sm text-white">{{ $meal->carbs ? $meal->carbs.' g' : 'Niet opgegeven' }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Vetten</dt>
                <dd class="mt-2 text-sm text-white">{{ $meal->fat ? $meal->fat.' g' : 'Niet opgegeven' }}</dd>
            </div>
            <div class="rounded-2xl bg-stone-950/40 p-4 sm:col-span-2">
                <dt class="text-xs uppercase tracking-wide text-stone-400">Notities</dt>
                <dd class="mt-2 text-sm leading-6 text-white">{{ $meal->notes ?? 'Geen notities.' }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('meals.edit', $meal) }}" class="rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">Bewerk maaltijd</a>
            <a href="{{ route('meals.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-medium text-stone-300 transition hover:bg-white/5">Terug naar maaltijden</a>
        </div>
    </div>
</x-layout>
