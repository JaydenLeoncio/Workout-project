<x-layout title="Maaltijden">
    <section class="rounded-3xl border border-white/10 bg-gradient-to-br from-lime-400/15 via-white/[0.04] to-emerald-400/10 p-6 sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Mijn voeding</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-white">Maaltijden bijhouden</h1>
                <p class="mt-3 max-w-xl text-sm leading-7 text-stone-300">Bewaar wat je eet, inclusief voedingswaarden, zodat je voeding en training samen kunt bekijken.</p>
            </div>
            <a href="{{ route('meals.create') }}" class="inline-flex items-center gap-2 self-start rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">+ Maaltijd toevoegen</a>
        </div>
    </section>

    @if ($meals->isEmpty())
        <div class="mt-8 rounded-3xl border border-dashed border-white/15 bg-white/[0.03] p-10 text-center">
            <h2 class="text-lg font-semibold text-white">Nog geen maaltijden opgeslagen</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-stone-400">Voeg je eerste maaltijd toe en houd je voeding overzichtelijk bij.</p>
        </div>
    @else
        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($meals as $meal)
                <article class="rounded-3xl border border-white/10 bg-white/[0.04] p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-lime-300">{{ $meal->eaten_on->locale('nl')->translatedFormat('D d F Y') }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-white">{{ $meal->name }}</h2>
                        </div>
                        <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-stone-300">{{ $meal->type }}</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 text-center">
                        <div class="rounded-xl bg-stone-950/40 px-2 py-3">
                            <p class="text-lg font-semibold text-white">{{ $meal->calories ?? '—' }}</p>
                            <p class="text-[11px] text-stone-400">calories</p>
                        </div>
                        <div class="rounded-xl bg-stone-950/40 px-2 py-3">
                            <p class="text-lg font-semibold text-white">{{ $meal->protein ?? '—' }}g</p>
                            <p class="text-[11px] text-stone-400">eiwitten</p>
                        </div>
                    </div>

                    <p class="mt-4 line-clamp-2 text-sm leading-6 text-stone-400">{{ $meal->notes ?? 'Geen notities toegevoegd.' }}</p>

                    <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-4">
                        <a href="{{ route('meals.show', $meal) }}" class="text-sm font-semibold text-lime-300 transition hover:text-lime-200">Bekijk &rarr;</a>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('meals.edit', $meal) }}" class="rounded-xl px-3 py-2 text-sm text-stone-300 transition hover:bg-white/5 hover:text-white">Bewerk</a>
                            <form method="POST" action="{{ route('meals.destroy', $meal) }}" onsubmit="return confirm('Weet je zeker dat je deze maaltijd wilt verwijderen?');">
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
</x-layout>
