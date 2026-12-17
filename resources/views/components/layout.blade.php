<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'FitPlanner' }} — FitPlanner</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
        <style>
            body { font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif; }
        </style>
    </head>
    <body class="min-h-screen bg-stone-950 text-stone-100 antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-lime-400/10 blur-3xl"></div>
            <div class="absolute top-1/3 -left-16 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>
        </div>

        <div class="relative mx-auto flex min-h-screen w-full max-w-7xl gap-6 px-4 py-5 sm:px-6 lg:px-8">
            <aside class="hidden w-64 shrink-0 lg:block">
                <div class="sticky top-6 rounded-3xl border border-white/10 bg-white/[0.04] p-6 backdrop-blur">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-lime-400 text-stone-950">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h1.5v10H7zM15.5 7H17v10h-1.5zM8.5 10h7v4h-7zM4.5 9H7v6H4.5zM17 9h2.5v6H17z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-lg font-semibold tracking-tight text-white">FitPlanner</p>
                            <p class="text-xs text-stone-400">Train met een plan</p>
                        </div>
                    </a>

                    @auth
                        <nav class="mt-10 space-y-2">
                            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('home') || request()->routeIs('workout-plans.index') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V21a.75.75 0 0 1-.75.75H14.25V15h-4.5v6.75H3.75A.75.75 0 0 1 3 21v-10.5Z"/></svg>
                                Overzicht
                            </a>
                            <a href="{{ route('workout-plans.create') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('workout-plans.create') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                Nieuw plan
                            </a>
                            <a href="{{ route('agenda-events.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('agenda-events.*') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 9h18M4.5 5.25h15A1.5 1.5 0 0 1 21 6.75v12.75a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 19.5V6.75a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
                                Agenda
                            </a>
                            <a href="{{ route('meals.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('meals.*') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Zm0-17V2.5M8.5 5.5 7 3.5m7 2 1.5-2M3.5 12h17"/></svg>
                                Maaltijden
                            </a>
                            @if (Auth::user()->is_admin)
                                <a href="{{ route('admin.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.*') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 3 7.5v9L12 21l9-4.5v-9L12 3Zm0 0v18M3 7.5l9 4.5 9-4.5"/></svg>
                                    Beheer
                                </a>
                            @endif
                        </nav>

                        <div class="mt-10 rounded-2xl border border-lime-400/20 bg-lime-400/10 p-4">
                            <p class="text-sm font-medium text-lime-200">Tip van de dag</p>
                            <p class="mt-2 text-sm leading-6 text-stone-300">Consistentie wint van perfectie. Een plan dat je volhoudt is altijd het beste plan.</p>
                        </div>
                    @else
                        <nav class="mt-10 space-y-2">
                            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('home') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V21a.75.75 0 0 1-.75.75H14.25V15h-4.5v6.75H3.75A.75.75 0 0 1 3 21v-10.5Z"/></svg>
                                Homescreen
                            </a>
                            <a href="{{ route('register') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('register*') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0"/></svg>
                                Account maken
                            </a>
                            <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs('login*') ? 'bg-lime-400 text-stone-950' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 8.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25h6.75A2.25 2.25 0 0 0 15 18v-2.25M10.5 12H21m0 0-3-3m3 3-3 3"/></svg>
                                Inloggen
                            </a>
                        </nav>
                    @endauth
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <header class="mb-6 flex items-center justify-between gap-4 rounded-3xl border border-white/10 bg-white/[0.04] px-5 py-4 backdrop-blur lg:px-6">
                    <div class="flex items-center gap-3 lg:hidden">
                        <a href="{{ route('home') }}" class="flex h-10 w-10 items-center justify-center rounded-2xl bg-lime-400 text-stone-950">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h1.5v10H7zM15.5 7H17v10h-1.5zM8.5 10h7v4h-7zM4.5 9H7v6H4.5zM17 9h2.5v6H17z" />
                            </svg>
                        </a>
                        <span class="text-lg font-semibold text-white">FitPlanner</span>
                    </div>
                    <div class="hidden lg:block">
                        <p class="text-sm text-stone-400">Jouw workout hub</p>
                        <p class="text-base font-medium text-white">{{ now()->locale('nl')->translatedFormat('l d F Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @auth
                            <span class="hidden text-sm text-stone-300 sm:inline">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center rounded-2xl border border-white/10 px-4 py-2.5 text-sm font-medium text-stone-300 transition hover:bg-white/5 hover:text-white">Uitloggen</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-2xl border border-white/10 px-4 py-2.5 text-sm font-medium text-stone-300 transition hover:bg-white/5 hover:text-white">Inloggen</a>
                        @endauth
                        @auth
                            <a href="{{ route('workout-plans.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-lime-400 px-4 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-lime-300">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                Maak workoutplan
                            </a>
                        @endauth
                    </div>
                </header>

                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                <main>
                    {{ $slot }}
                </main>

                <footer class="mt-10 pb-4 text-center text-xs text-stone-500">
                    FitPlanner — gebouwd met Laravel. Blijf bewegen.
                </footer>
            </div>
        </div>
    </body>
</html>
