<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SportPay') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/jpeg" href="/logo.jpeg">
        <link rel="shortcut icon" type="image/jpeg" href="/logo.jpeg">
        <link rel="apple-touch-icon" href="/logo.jpeg">

        <!-- Dynamic Theme CSS Variables -->
        @if(isset($currentTheme))
        <style>
            :root {
                --color-primary: {{ $currentTheme['primary_color'] ?? '#10B981' }};
                --color-secondary: {{ $currentTheme['secondary_color'] ?? '#047857' }};
            }
        </style>
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            @keyframes blob {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
            .animate-blob {
                animation: blob 7s infinite;
            }
            .animation-delay-2000 {
                animation-delay: 2s;
            }
            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50 selection:bg-emerald-500 selection:text-white">
        <div class="min-h-screen flex">
            <!-- Left Side: Form -->
            <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 lg:flex-none lg:w-[480px] xl:w-[560px] bg-white relative z-10 shadow-2xl">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-400 to-blue-500"></div>
                <div class="mx-auto w-full max-w-sm lg:max-w-md">
                    <!-- Language Switcher (top right of the form panel) -->
                    <div class="flex justify-end mb-4">
                        <x-language-switcher />
                    </div>

                    <!-- Logo & Header -->
                    <div class="mb-10 transform transition-all duration-700 translate-y-0 opacity-100 starting:opacity-0 starting:-translate-y-4">
                        <a href="/" class="flex items-center gap-2 mb-8 group inline-flex">
                            <img src="/logo.jpeg" alt="SportPay Logo" class="h-10 w-10 rounded-lg object-cover group-hover:scale-110 transition-transform shadow-md">
                            <span class="font-bold text-2xl tracking-tight text-gray-900 group-hover:text-emerald-600 transition-colors">SportPay</span>
                        </a>
                        
                        @if(request()->routeIs('login'))
                            <h2 class="text-3xl font-extrabold text-gray-900">{{ __('app.welcome_back') }}</h2>
                            <p class="mt-2 text-sm text-gray-600">{{ __('app.sign_in_details') }}</p>
                        @elseif(request()->routeIs('register'))
                            <h2 class="text-3xl font-extrabold text-gray-900">{{ __('app.create_account') }}</h2>
                            <p class="mt-2 text-sm text-gray-600">{{ __('app.join_athletes') }}</p>
                        @else
                            <h2 class="text-3xl font-extrabold text-gray-900">{{ __('app.authentication') }}</h2>
                        @endif
                    </div>

                    <!-- The Form Slot -->
                    <div class="mt-8 transform transition-all duration-700 delay-100 translate-y-0 opacity-100 starting:opacity-0 starting:translate-y-4">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            <!-- Right Side: Visuals (Hidden on Mobile) -->
            <div class="hidden lg:block relative flex-1 w-0 overflow-hidden bg-gray-50">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-emerald-100/40 via-gray-50 to-gray-50"></div>
                
                <!-- Animated background shapes -->
                <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
                <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000"></div>
                <div class="absolute bottom-1/4 left-1/3 w-96 h-96 bg-green-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-4000"></div>

                <div class="absolute inset-0 flex flex-col justify-center items-center p-12 z-10">
                    <div class="max-w-md text-center transform transition-all duration-1000 scale-100 opacity-100 starting:opacity-0 starting:scale-95">
                        <!-- Floating card -->
                        <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/50 mb-10 relative group hover:-translate-y-2 transition-transform duration-500">
                            <div class="absolute -top-6 -right-6 w-12 h-12 bg-emerald-500 rounded-full flex items-center justify-center text-white shadow-lg shadow-emerald-500/40 animate-bounce">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center text-white text-2xl font-bold shadow-inner">
                                    FC
                                </div>
                                <div class="text-left">
                                    <h4 class="text-gray-900 font-bold text-lg">Football Club Pro</h4>
                                    <p class="text-emerald-600 text-sm font-medium">License Active</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 w-3/4"></div>
                                </div>
                                <div class="h-2 w-2/3 bg-gray-100 rounded-full"></div>
                            </div>
                        </div>

                        <h3 class="text-3xl font-bold text-gray-900 mb-4">{{ __('app.manage_sport_digitally', [], 'fr') != 'app.manage_sport_digitally' ? __('app.manage_sport_digitally') : 'Gérez votre sport' }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-blue-600">{{ app()->getLocale() === 'fr' ? 'numériquement' : 'digitally' }}</span></h3>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            {{ app()->getLocale() === 'fr' ? 'SportPay simplifie les paiements, la gestion des licences et des fédérations sur une seule plateforme.' : 'SportPay streamlines payments, licensing, and federation management in one unified platform.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
