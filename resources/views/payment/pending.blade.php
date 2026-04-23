<x-app-layout>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
        <div class="max-w-lg w-full text-center">

            <!-- Animated Icon -->
            <div class="w-28 h-28 mx-auto mb-8 relative">
                <div class="absolute inset-0 bg-amber-100 rounded-full animate-ping opacity-40"></div>
                <div class="relative w-28 h-28 bg-amber-50 border-4 border-amber-200 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-14 h-14 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Content Card -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-10">
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-3">
                    Paiement en attente
                </h1>
                <p class="text-gray-500 text-base leading-relaxed mb-6">
                    Nous préparons votre espace de paiement sécurisé. Cette fonctionnalité sera bientôt disponible avec CinetPay.
                </p>

                <!-- Payment gateway logos -->
                <div class="flex justify-center items-center gap-4 mb-8">
                    <div class="px-4 py-2 bg-yellow-400 rounded-lg font-bold text-yellow-900 text-sm shadow-sm">
                        MTN Money
                    </div>
                    <div class="px-4 py-2 bg-orange-500 rounded-lg font-bold text-white text-sm shadow-sm">
                        Orange Money
                    </div>
                    <div class="px-4 py-2 bg-blue-600 rounded-lg font-bold text-white text-sm shadow-sm">
                        Moov Money
                    </div>
                </div>

                <!-- Integration badge -->
                <div class="bg-amber-50 border border-amber-100 rounded-xl p-4 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-amber-700">
                            Intégration Mobile Money (Orange, MTN, Moov) en cours de finalisation.
                        </p>
                    </div>
                </div>

                <!-- Back button -->
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-700 text-white px-8 py-3 rounded-full font-semibold transition-all shadow-lg transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Retourner au tableau de bord
                </a>
            </div>

            <p class="text-gray-400 text-sm mt-6">
                &copy; {{ date('Y') }} SportPay — Tous droits réservés.
            </p>
        </div>
    </div>
</x-app-layout>
