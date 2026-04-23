<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SportPay - Simplify Sports Payments & Licensing</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
    @endif
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 selection:bg-emerald-500 selection:text-white" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">

    <!-- Navbar -->
    <nav :class="{ 'bg-white/80 backdrop-blur-md shadow-sm': scrolled, 'bg-transparent': !scrolled }" class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span class="font-bold text-2xl tracking-tight text-gray-900">SportPay</span>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#features" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors">Features</a>
                    <a href="#how-it-works" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors">How it Works</a>
                    <a href="#contact" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors">Contact</a>
                </div>
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-emerald-600 font-medium">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden md:block text-gray-600 hover:text-emerald-600 font-medium transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-full font-medium transition-all shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 transform hover:-translate-y-0.5">Get Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <!-- Background gradients -->
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-emerald-100/50 via-gray-50 to-gray-50"></div>
            <!-- Animated shapes -->
            <div class="absolute top-20 left-10 w-72 h-72 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-40 right-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-40 w-72 h-72 bg-green-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                <div class="lg:col-span-6 text-center lg:text-left">
                    <h1 class="text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight mb-6 leading-tight">
                        Simplify Sports <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-blue-600">Payments & Licensing</span>
                    </h1>
                    <p class="text-lg lg:text-xl text-gray-600 mb-10 max-w-2xl mx-auto lg:mx-0">
                        The ultimate platform for athletes, clubs, and federations. Manage licenses, collect dues via Mobile Money, and grow your sport seamlessly.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('register') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all shadow-xl shadow-emerald-500/30 hover:shadow-emerald-500/50 transform hover:-translate-y-1 flex items-center justify-center gap-2">
                            Get Started
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                        <a href="#how-it-works" class="bg-white hover:bg-gray-50 text-gray-800 px-8 py-4 rounded-full font-semibold text-lg border border-gray-200 transition-all hover:shadow-md flex items-center justify-center">
                            Learn More
                        </a>
                    </div>
                </div>
                
                <!-- Hero Image/Illustration -->
                <div class="lg:col-span-6 mt-16 lg:mt-0 relative" x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
                    <div class="relative rounded-2xl bg-gradient-to-tr from-emerald-100 to-white p-2 shadow-2xl shadow-emerald-500/20 transform transition-all duration-1000 translate-y-10 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                        <div class="absolute inset-0 bg-gradient-to-tr from-emerald-500/10 to-transparent rounded-2xl"></div>
                        <img src="https://images.unsplash.com/photo-1518605368461-1e1e11111111?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Sports athlete runner" class="rounded-xl w-full h-auto object-cover opacity-90 mix-blend-luminosity hover:mix-blend-normal transition-all duration-700" onerror="this.src='https://images.unsplash.com/photo-1461896836934-ffe607ba8211?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" />
                        <!-- Floating badge -->
                        <div class="absolute -left-8 top-1/4 bg-white p-4 rounded-2xl shadow-xl animate-bounce-slow flex items-center gap-4 hidden sm:flex">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">License Validated</p>
                                <p class="text-gray-900 font-bold">John Doe</p>
                            </div>
                        </div>
                        <!-- Floating badge 2 -->
                        <div class="absolute -right-8 bottom-1/4 bg-white p-4 rounded-2xl shadow-xl animate-bounce-slow animation-delay-2000 flex items-center gap-4 hidden sm:flex">
                            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                                <span class="font-bold text-xs">MTN</span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Payment Received</p>
                                <p class="text-gray-900 font-bold">15,000 XOF</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-emerald-600 font-semibold tracking-wide uppercase text-sm mb-2">Platform Features</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Everything you need to manage your sport</h3>
                <p class="text-gray-600 text-lg">Designed specifically for the African sports ecosystem. Fast, secure, and accessible everywhere.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300 transform hover:-translate-y-2 border border-transparent hover:border-gray-100 group">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Easy License Management</h4>
                    <p class="text-gray-600 leading-relaxed">Request, validate, and renew sports licenses digitally. No more paperwork or lost physical cards.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300 transform hover:-translate-y-2 border border-transparent hover:border-gray-100 group">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-green-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Secure Payments</h4>
                    <p class="text-gray-600 leading-relaxed">Integrated with Mobile Money (Orange, MTN, Moov) and credit cards. Secure, instant, and transparent.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300 transform hover:-translate-y-2 border border-transparent hover:border-gray-100 group">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Club & Federation Admin</h4>
                    <p class="text-gray-600 leading-relaxed">Powerful dashboards for clubs to manage athletes, and for federations to oversee the entire ecosystem.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300 transform hover:-translate-y-2 border border-transparent hover:border-gray-100 group">
                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Mobile Friendly</h4>
                    <p class="text-gray-600 leading-relaxed">Fully responsive design. Athletes can request licenses and pay directly from their smartphones.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-emerald-600 font-semibold tracking-wide uppercase text-sm mb-2">Simple Process</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How SportPay works</h3>
            </div>

            <div class="relative">
                <!-- Connecting line -->
                <div class="hidden md:block absolute top-12 left-0 w-full h-0.5 bg-gray-200"></div>

                <div class="grid md:grid-cols-4 gap-8">
                    <!-- Step 1 -->
                    <div class="relative text-center">
                        <div class="w-24 h-24 mx-auto bg-white rounded-full border-4 border-gray-50 shadow-md flex items-center justify-center relative z-10 mb-6 group hover:border-emerald-500 transition-colors">
                            <span class="text-2xl font-bold text-emerald-600">1</span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Sign Up</h4>
                        <p class="text-gray-600">Create your athlete or club account in seconds.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative text-center">
                        <div class="w-24 h-24 mx-auto bg-white rounded-full border-4 border-gray-50 shadow-md flex items-center justify-center relative z-10 mb-6 group hover:border-emerald-500 transition-colors">
                            <span class="text-2xl font-bold text-emerald-600">2</span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Request License</h4>
                        <p class="text-gray-600">Upload your documents and select your club/discipline.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative text-center">
                        <div class="w-24 h-24 mx-auto bg-white rounded-full border-4 border-gray-50 shadow-md flex items-center justify-center relative z-10 mb-6 group hover:border-emerald-500 transition-colors">
                            <span class="text-2xl font-bold text-emerald-600">3</span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Pay Online</h4>
                        <p class="text-gray-600">Pay securely using Mobile Money or credit card.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative text-center">
                        <div class="w-24 h-24 mx-auto bg-white rounded-full border-4 border-gray-50 shadow-md flex items-center justify-center relative z-10 mb-6 group hover:border-emerald-500 transition-colors">
                            <span class="text-2xl font-bold text-emerald-600">4</span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-2">Get Validated</h4>
                        <p class="text-gray-600">Federation reviews and instantly validates your digital license.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-emerald-600 relative overflow-hidden">
        <!-- Abstract background shapes -->
        <div class="absolute inset-0 opacity-10">
            <svg class="absolute right-0 top-0 transform translate-x-1/3 -translate-y-1/4 h-full" viewBox="0 0 400 400" fill="none"><circle cx="200" cy="200" r="200" fill="currentColor"/></svg>
            <svg class="absolute left-0 bottom-0 transform -translate-x-1/3 translate-y-1/4 h-full" viewBox="0 0 400 400" fill="none"><circle cx="200" cy="200" r="200" fill="currentColor"/></svg>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Ready to digitize your sport?</h2>
            <p class="text-emerald-100 text-lg md:text-xl mb-10 max-w-2xl mx-auto">
                Join thousands of athletes, clubs, and federations who have already simplified their administrative and financial processes.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-white text-emerald-600 hover:bg-gray-50 px-8 py-4 rounded-full font-bold text-lg transition-all shadow-lg transform hover:-translate-y-1">
                    Create free account
                </a>
                <a href="#contact" class="bg-emerald-700 text-white hover:bg-emerald-800 border border-emerald-500 px-8 py-4 rounded-full font-bold text-lg transition-all transform hover:-translate-y-1">
                    Contact Sales
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-900 pt-16 pb-8 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="h-6 w-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="font-bold text-xl tracking-tight text-white">SportPay</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        Simplifying sports payments and licensing across Africa. Empowering athletes and federations with digital tools.
                    </p>
                    <div class="flex space-x-4">
                        <!-- Social Icons -->
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">Twitter</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Platform</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Athletes</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Clubs</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Federations</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} SportPay. All rights reserved.</p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <span>Designed for African Sports</span>
                    <span class="inline-block w-4 h-4 rounded-full bg-green-500"></span>
                    <span class="inline-block w-4 h-4 rounded-full bg-yellow-500"></span>
                    <span class="inline-block w-4 h-4 rounded-full bg-red-500"></span>
                </div>
            </div>
        </div>
    </footer>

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
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(-5%); animation-timing-function: cubic-bezier(0.8,0,1,1); }
            50% { transform: none; animation-timing-function: cubic-bezier(0,0,0.2,1); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 3s infinite;
        }
    </style>
</body>
</html>
