<x-organization-layout>
    <x-slot name="header">
        Tableau de bord - {{ $federation->name ?? 'Fédération' }}
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">

        <!-- Total Clubs -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-brand-primary/10 rounded-lg p-3">
                        <svg class="h-8 w-8 text-brand-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Clubs Affiliés</dt>
                            <dd><div class="text-2xl font-bold text-gray-900">{{ $stats['clubs_count'] }}</div></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-sm">
                <a href="{{ route('federation.clubs.index') }}" class="font-medium text-brand-primary hover:text-brand-secondary transition-colors">Gérer les clubs &rarr;</a>
            </div>
        </div>

        <!-- Total Athletes -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-brand-primary/10 rounded-lg p-3">
                        <svg class="h-8 w-8 text-brand-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Athlètes</dt>
                            <dd><div class="text-2xl font-bold text-gray-900">{{ $stats['athletes_count'] }}</div></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-sm">
                <a href="{{ route('federation.athletes.index') }}" class="font-medium text-brand-primary hover:text-brand-secondary transition-colors">Voir la liste &rarr;</a>
            </div>
        </div>

        <!-- Revenue -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-brand-primary/10 rounded-lg p-3">
                        <svg class="h-8 w-8 text-brand-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Revenus Licences</dt>
                            <dd><div class="text-2xl font-bold text-gray-900">{{ $stats['revenue'] }}</div></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-sm">
                <a href="#" class="font-medium text-brand-primary hover:text-brand-secondary transition-colors">Historique paiements &rarr;</a>
            </div>
        </div>

        <!-- Publications actives -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-amber-100 rounded-lg p-3">
                        <svg class="h-8 w-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Publications Actives</dt>
                            <dd><div class="text-2xl font-bold text-gray-900">{{ $stats['active_pub_count'] }}</div></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-sm">
                <span class="text-gray-500">{{ $stats['publications_count'] }} publications au total</span>
            </div>
        </div>
    </div>

    <!-- Publications Section -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6 mb-8">
        <x-publications-manager
            :publications="$publications"
            :store-route="route('federation.publications.store')"
            update-route-name="federation/publications"
            :delete-route-name="'federation.publications.destroy'"
        />
    </div>

    <!-- Recent Activity & Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Clubs -->
        <div class="bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Derniers Clubs</h3>
                <a href="{{ route('federation.clubs.index') }}" class="text-sm font-medium text-brand-primary hover:text-brand-secondary transition-colors">Voir tout</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentClubs as $club)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center font-bold text-gray-500 text-xs">
                                            {{ substr($club->name, 0, 1) }}
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $club->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $club->users_count }} athlètes</td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-10 text-center text-gray-400">Aucun club.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Athletes -->
        <div class="bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Derniers Athlètes</h3>
                <a href="{{ route('federation.athletes.index') }}" class="text-sm font-medium text-brand-primary hover:text-brand-secondary transition-colors">Voir tout</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentAthletes as $athlete)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-brand-primary/10 text-brand-primary flex items-center justify-center font-bold text-xs">
                                            {{ substr($athlete->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $athlete->name }}</p>
                                            <p class="text-[10px] text-gray-400">{{ $athlete->club->name ?? 'Sans club' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400 text-right">{{ $athlete->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-10 text-center text-gray-400">Aucun athlète.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-organization-layout>
