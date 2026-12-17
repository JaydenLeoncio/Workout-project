<x-layout title="Account aanmaken">
    <div class="mx-auto max-w-xl rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Nieuw account</p>
        <h1 class="mt-3 text-2xl font-semibold text-white">Maak je FitPlanner account</h1>
        <p class="mt-2 text-sm leading-6 text-stone-400">Bewaar vanaf nu al je workoutplannen, agenda en maaltijden persoonlijk.</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-stone-200">Naam</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('name') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-stone-200">E-mailadres</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('email') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-stone-200">Wachtwoord</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('password') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-stone-200">Bevestig wachtwoord</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
            </div>
            <button type="submit" class="w-full rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">Account aanmaken en inloggen</button>
        </form>

        <p class="mt-6 text-sm text-stone-400">Heb je al een account? <a href="{{ route('login') }}" class="font-medium text-lime-200 hover:text-lime-100">Log in</a></p>
    </div>
</x-layout>
