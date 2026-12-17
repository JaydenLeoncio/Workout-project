<x-layout title="Beheer">
    <section class="rounded-3xl border border-white/10 bg-gradient-to-br from-lime-400/15 via-white/[0.04] to-emerald-400/10 p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-200">Admin</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-white">FitPlanner beheer</h1>
        <p class="mt-3 max-w-xl text-sm leading-7 text-stone-300">Overzicht van alle accounts en de hoeveelheid opgeslagen workouts, afspraken en maaltijden.</p>
    </section>

    <section class="mt-8 overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04]">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wide text-stone-400">
                    <tr>
                        <th class="px-5 py-4">Gebruiker</th>
                        <th class="px-5 py-4">Rol</th>
                        <th class="px-5 py-4">Workouts</th>
                        <th class="px-5 py-4">Agenda</th>
                        <th class="px-5 py-4">Maaltijden</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-medium text-white">{{ $user->name }}</p>
                                <p class="mt-1 text-xs text-stone-400">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs {{ $user->is_admin ? 'bg-lime-400/15 text-lime-200' : 'bg-white/5 text-stone-300' }}">
                                    {{ $user->is_admin ? 'Admin' : 'Gebruiker' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-stone-200">{{ $user->workout_plans_count }}</td>
                            <td class="px-5 py-4 text-stone-200">{{ $user->agenda_events_count }}</td>
                            <td class="px-5 py-4 text-stone-200">{{ $user->meals_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layout>
