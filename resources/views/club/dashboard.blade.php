<x-organization-layout>
    <x-slot name="header">
        {{ __('app.dashboard') }} - {{ $club->name ?? 'Club' }}
        @if($club && $club->federation)
            <span class="ml-3 text-sm font-normal text-gray-500 border-l border-gray-300 pl-3">Affilié à {{ $club->federation->name }}</span>
        @endif
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 mb-8">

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
                <a href="#" class="font-medium text-brand-primary hover:text-brand-secondary transition-colors">Gérer les athlètes &rarr;</a>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">Cotisations Club</dt>
                            <dd><div class="text-2xl font-bold text-gray-900">{{ $stats['revenue'] }}</div></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-sm">
                <a href="#" class="font-medium text-brand-primary hover:text-brand-secondary transition-colors">Voir les paiements &rarr;</a>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('app.pub_active_count') }}</dt>
                            <dd><div class="text-2xl font-bold text-gray-900">{{ $stats['active_pub_count'] }}</div></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 text-sm">
                <span class="text-gray-500">{{ $stats['publications_count'] }} {{ __('app.pub_total') }}</span>
            </div>
        </div>
    </div>

    <!-- Publications Section -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6 mb-8">
        <x-publications-manager
            :publications="$publications"
            :store-route="route('club.publications.store')"
            update-route-name="club/publications"
            :delete-route-name="'club.publications.destroy'"
        />
    </div>

    <!-- Licence Requests -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Demandes de licences en attente</h3>
        </div>
        <div class="p-6 text-center text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <p>Toutes les demandes ont été traitées.</p>
        </div>
    </div>
</x-organization-layout>
