<x-app-layout>
    @php
        $sportModel = $user->sport;
        $clubModel  = $user->club;
        $fedModel   = $user->federation;

        // Sport name (lowercase) for string matching
        $sportName  = strtolower($sportModel->name ?? '');

        // Use the sport's own theme_color if available, fallback to emerald
        $sportHex   = $sportModel->theme_color ?? '#10B981';

        // Default Theme
        $theme = [
            'color'    => 'emerald',
            'bg'       => 'from-emerald-600 to-teal-800',
            'hex'      => $sportHex,
            'icon'     => '<svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>',
            'bgImage'  => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=1200&q=80',
            'greeting' => __('app.greeting_generic'),
        ];

        if (str_contains($sportName, 'football') || str_contains($sportName, 'soccer')) {
            $theme['color']   = 'green';
            $theme['bg']      = 'from-green-600 to-emerald-900';
            $theme['icon']    = '<svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" /></svg>';
            $theme['bgImage'] = 'https://images.unsplash.com/photo-1518609878373-06d740f60d8b?auto=format&fit=crop&w=1200&q=80';
            $theme['greeting']= __('app.ready_pitch');
        } elseif (str_contains($sportName, 'basket')) {
            $theme['color']   = 'orange';
            $theme['bg']      = 'from-orange-500 to-red-800';
            $theme['icon']    = '<svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            $theme['bgImage'] = 'https://images.unsplash.com/photo-1519861531473-920026073cb6?auto=format&fit=crop&w=1200&q=80';
            $theme['greeting']= __('app.attack_parquet');
        } elseif (str_contains($sportName, 'tennis')) {
            $theme['color']   = 'lime';
            $theme['bg']      = 'from-lime-500 to-green-800';
            $theme['icon']    = '<svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            $theme['bgImage'] = 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1200&q=80';
            $theme['greeting']= __('app.tennis_greeting');
        } elseif (str_contains($sportName, 'handball')) {
            $theme['color']   = 'red';
            $theme['bg']      = 'from-red-600 to-rose-900';
            $theme['greeting']= __('app.route_victory');
        } elseif (str_contains($sportName, 'athl')) {
            $theme['color']   = 'violet';
            $theme['bg']      = 'from-violet-600 to-purple-900';
            $theme['bgImage'] = 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80';
            $theme['greeting']= __('app.push_limits');
        } elseif (str_contains($sportName, 'natation') || str_contains($sportName, 'swim')) {
            $theme['color']   = 'cyan';
            $theme['bg']      = 'from-cyan-500 to-blue-800';
            $theme['greeting']= __('app.dive_excellence');
        } elseif (str_contains($sportName, 'boxe') || str_contains($sportName, 'box')) {
            $theme['color']   = 'red';
            $theme['bg']      = 'from-red-700 to-gray-900';
            $theme['greeting']= __('app.in_ring');
        } elseif (str_contains($sportName, 'judo') || str_contains($sportName, 'karat')) {
            $theme['color']   = 'purple';
            $theme['bg']      = 'from-purple-700 to-indigo-900';
            $theme['greeting']= __('app.honor_first');
        } elseif (str_contains($sportName, 'rugby')) {
            $theme['color']   = 'green';
            $theme['bg']      = 'from-green-700 to-lime-900';
            $theme['greeting']= __('app.together_further');
        } elseif (str_contains($sportName, 'volley')) {
            $theme['color']   = 'pink';
            $theme['bg']      = 'from-pink-500 to-rose-800';
            $theme['greeting']= __('app.jump_higher');
        }

        // If the club has its own primary_color, use it to override the header gradient
        $clubPrimary    = $clubModel->primary_color ?? null;
        $clubSecondary  = $clubModel->secondary_color ?? null;

        // Display names (safe, from model attributes)
        $clubName       = $clubModel->name ?? null;
        $fedName        = $fedModel->name ?? null;
        $sportLabel     = $sportModel->name ?? __('app.greeting_generic');
    @endphp

    <div class="min-h-screen bg-gray-50 pb-12">
        <!-- Personalized Hero Header -->
        <div class="relative pt-24 pb-32 overflow-hidden"
             style="{{ $clubPrimary ? 'background: linear-gradient(135deg, '.$clubPrimary.' 0%, '.($clubSecondary ?? '#1e293b').' 100%)' : '' }}"
             @class(['bg-gradient-to-br '.$theme['bg'] => !$clubPrimary])>
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 opacity-20 mix-blend-overlay">
                <img src="{{ $theme['bgImage'] }}" alt="Sport Background" class="w-full h-full object-cover">
            </div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="md:flex md:items-center md:justify-between">
                    <div class="flex items-center space-x-5">
                        <div class="flex-shrink-0">
                            <div class="h-20 w-20 rounded-full border-4 border-white/30 bg-white/10 backdrop-blur-sm flex items-center justify-center shadow-2xl transform transition-transform hover:scale-110">
                                {!! $theme['icon'] !!}
                            </div>
                        </div>
                        <div>
                            <h1 class="text-4xl font-extrabold text-white sm:text-5xl tracking-tight">
                                {{ $theme['greeting'] }}, <br><span class="text-white/80">{{ $user->name }}</span>
                            </h1>
                            <p class="text-xl font-medium text-white/80 mt-2">
                                {{ $clubName ? $clubName . ' • ' : '' }}{{ $sportLabel }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 flex flex-col-reverse justify-stretch space-y-4 space-y-reverse sm:flex-row-reverse sm:justify-end sm:space-x-reverse sm:space-y-0 sm:space-x-3 md:mt-0 md:flex-row md:space-x-3">
                        <a href="{{ route('payment.pending') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-lg text-{{ $theme['color'] }}-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-{{ $theme['color'] }}-600 focus:ring-white transition-all transform hover:-translate-y-1">
                            Payer mes cotisations
                        </a>
                        <button type="button" class="inline-flex items-center justify-center px-6 py-3 border-2 border-white/30 backdrop-blur-sm text-base font-medium rounded-full text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-{{ $theme['color'] }}-600 focus:ring-white transition-all transform hover:-translate-y-1">
                            Voir ma licence numérique
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Dashboard Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-10">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                
                <!-- License Status Card -->
                <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300 transform hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Statut de la licence</h3>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                Active
                            </span>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Fédération</p>
                                <p class="text-gray-900 font-semibold">{{ $fedName ?? __('app.not_assigned') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Club</p>
                                <p class="text-gray-900 font-semibold">{{ $clubName ?? __('app.not_assigned') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Valide jusqu'au</p>
                                <p class="text-gray-900 font-semibold">Dec 31, {{ date('Y') }}</p>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-{{ $theme['color'] }}-500 h-2 rounded-full" style="width: 75%"></div>
                            </div>
                            <p class="text-xs text-gray-500 text-right">3 mois restant(s)</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                        <a href="#" class="text-sm font-medium text-{{ $theme['color'] }}-600 hover:text-{{ $theme['color'] }}-500 flex items-center justify-between">
                            Demander un renouvellement
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Recent Payments Card -->
                <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300 transform hover:-translate-y-1">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Paiements récents</h3>
                        <ul class="divide-y divide-gray-100">
                            <li class="py-3 flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-{{ $theme['color'] }}-100 flex items-center justify-center text-{{ $theme['color'] }}-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">Cotisation annuelle</p>
                                        <p class="text-xs text-gray-500">Jan 12, {{ date('Y') }} • MTN Money</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-gray-900">15,000 XOF</span>
                            </li>
                            <li class="py-3 flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-{{ $theme['color'] }}-100 flex items-center justify-center text-{{ $theme['color'] }}-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">Adhésion au club</p>
                                        <p class="text-xs text-gray-500">Feb 01, {{ date('Y') }} • Orange Money</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-gray-900">5,000 XOF</span>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                        <a href="#" class="text-sm font-medium text-{{ $theme['color'] }}-600 hover:text-{{ $theme['color'] }}-500 flex items-center justify-between">
                            Voir tout Transactions
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Club/Fed Targeted Publications -->
                <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300 transform hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Actions & Annonces</h3>
                            <span class="flex h-3 w-3">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-{{ $theme['color'] }}-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-3 w-3 bg-{{ $theme['color'] }}-500"></span>
                            </span>
                        </div>
                        <div class="space-y-4 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                            @forelse($publications as $pub)
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-{{ $theme['color'] }}-200 transition-colors group relative">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded-md {{ $pub->typeBadgeClass() }}">
                                                    {{ $pub->typeLabel() }}
                                                </span>
                                                <span class="text-[10px] text-gray-400 font-medium">
                                                    {{ $pub->publisher_type === 'App\Models\Club' ? __('app.pub_from_club') : __('app.pub_from_federation') }}
                                                </span>
                                            </div>
                                            <h4 class="text-sm font-bold text-gray-900">{{ $pub->title }}</h4>
                                            @if($pub->description)
                                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $pub->description }}</p>
                                            @endif
                                            
                                            @if($pub->type === 'payment' && $pub->amount)
                                                <div class="mt-3 flex items-center justify-between">
                                                    <span class="text-sm font-black text-gray-900">{{ $pub->formattedAmount() }}</span>
                                                    <a href="{{ route('payment.pending') }}" class="text-xs font-bold text-white bg-gray-900 px-3 py-1.5 rounded-lg hover:bg-{{ $theme['color'] }}-600 transition-colors">
                                                        Payer maintenant
                                                    </a>
                                                </div>
                                            @elseif($pub->type === 'event' && $pub->due_date)
                                                <div class="mt-2 flex items-center gap-1 text-[11px] font-bold text-{{ $theme['color'] }}-600">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    {{ $pub->due_date->format('d/m/Y') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    <p class="text-xs text-gray-400">Aucune publication</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- Quick Actions Grid -->
            <h3 class="text-xl font-bold text-gray-900 mt-12 mb-6">Actions rapides</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="#" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-lg hover:border-{{ $theme['color'] }}-300 transition-all group">
                    <div class="w-12 h-12 mx-auto bg-gray-50 rounded-full flex items-center justify-center mb-3 group-hover:bg-{{ $theme['color'] }}-50 group-hover:text-{{ $theme['color'] }}-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-700 group-hover:text-gray-900">Ma licence</span>
                </a>
                <a href="#" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-lg hover:border-{{ $theme['color'] }}-300 transition-all group">
                    <div class="w-12 h-12 mx-auto bg-gray-50 rounded-full flex items-center justify-center mb-3 group-hover:bg-{{ $theme['color'] }}-50 group-hover:text-{{ $theme['color'] }}-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-700 group-hover:text-gray-900">Nouvelle demande</span>
                </a>
                <a href="#" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-lg hover:border-{{ $theme['color'] }}-300 transition-all group">
                    <div class="w-12 h-12 mx-auto bg-gray-50 rounded-full flex items-center justify-center mb-3 group-hover:bg-{{ $theme['color'] }}-50 group-hover:text-{{ $theme['color'] }}-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-700 group-hover:text-gray-900">Modes de paiement</span>
                </a>
                <a href="#" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-lg hover:border-{{ $theme['color'] }}-300 transition-all group">
                    <div class="w-12 h-12 mx-auto bg-gray-50 rounded-full flex items-center justify-center mb-3 group-hover:bg-{{ $theme['color'] }}-50 group-hover:text-{{ $theme['color'] }}-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-700 group-hover:text-gray-900">Modifier le profil</span>
                </a>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>
</x-app-layout>
