<x-layout title="FitPlanner">
    <section class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-lime-400/20 via-white/[0.04] to-emerald-400/10 p-6 sm:p-10">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-lime-400/10 blur-2xl"></div>
        <div class="relative max-w-2xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-lime-400/30 bg-lime-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">
                <span class="h-1.5 w-1.5 rounded-full bg-lime-300"></span>
                Jouw persoonlijke FitPlanner
            </p>
            <h1 class="mt-5 text-3xl font-semibold tracking-tight text-white sm:text-5xl">
                Train slimmer.<br><span class="text-lime-300">Bewaar alles op één plek.</span>
            </h1>
            <p class="mt-5 max-w-xl text-sm leading-7 text-stone-300 sm:text-base">
                Maak een gratis account en bewaar je persoonlijke workoutplannen, je trainingsagenda en al je maaltijden. Zo blijft je hele routine overzichtelijk en altijd bij de hand.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="inline-flex items-center rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">Account aanmaken</a>
                <a href="{{ route('login') }}" class="inline-flex items-center rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-stone-200 transition hover:bg-white/5">Ik heb al een account</a>
            </div>
        </div>
    </section>

    <section class="mt-8 grid gap-5 md:grid-cols-3">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
            <p class="text-sm font-semibold text-lime-200">01 · Workouts</p>
            <p class="mt-3 text-sm leading-6 text-stone-300">Stel zelf oefeningen, sets en rusttijden samen die bij jouw doel passen.</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
            <p class="text-sm font-semibold text-lime-200">02 · Agenda</p>
            <p class="mt-3 text-sm leading-6 text-stone-300">Plan trainingen op datum en koppel ze aan een bestaand workoutplan.</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
            <p class="text-sm font-semibold text-lime-200">03 · Maaltijden</p>
            <p class="mt-3 text-sm leading-6 text-stone-300">Houd je voeding bij met calories, eiwitten, koolhydraten en vetten.</p>
        </div>
    </section>
</x-layout>
