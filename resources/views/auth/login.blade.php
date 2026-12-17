<x-layout title="Inloggen">
    <div class="mx-auto max-w-xl rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Welkom terug</p>
        <h1 class="mt-3 text-2xl font-semibold text-white">Log in op FitPlanner</h1>
        <p class="mt-2 text-sm leading-6 text-stone-400">Je workoutplannen, agenda en maaltijden wachten op je.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-stone-200">E-mailadres</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
                @error('email') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-stone-200">Wachtwoord</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-2 w-full rounded-2xl border border-white/10 bg-stone-900 px-4 py-3 text-sm text-white outline-none focus:border-lime-400">
            </div>
            <label class="flex items-center gap-3 text-sm text-stone-300">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-white/20 bg-stone-900 text-lime-400 focus:ring-lime-400">
                Onthoud mij
            </label>
            <button type="submit" class="w-full rounded-2xl bg-lime-400 px-5 py-3 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">Inloggen</button>
        </form>

        <p class="mt-6 text-sm text-stone-400">Nog geen account? <a href="{{ route('register') }}" class="font-medium text-lime-200 hover:text-lime-100">Maak er één aan</a></p>
    </div>
</x-layout>
