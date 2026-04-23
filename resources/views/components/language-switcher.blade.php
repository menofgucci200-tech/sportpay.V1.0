@php $currentLocale = app()->getLocale(); @endphp

<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false"
        class="flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all duration-200 border border-transparent hover:border-gray-200">
        {{-- Flag emoji based on locale --}}
        @if($currentLocale === 'fr')
            <span class="text-base">🇫🇷</span>
            <span class="hidden sm:inline">FR</span>
        @else
            <span class="text-base">🇬🇧</span>
            <span class="hidden sm:inline">EN</span>
        @endif
        <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
         class="absolute right-0 mt-2 w-36 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 py-1 z-50"
         style="display:none;">

        <a href="{{ route('language.switch', 'fr') }}"
           class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors {{ $currentLocale === 'fr' ? 'font-semibold text-emerald-600 bg-emerald-50' : '' }}">
            <span class="text-base">🇫🇷</span>
            <span>Français</span>
            @if($currentLocale === 'fr')
                <svg class="w-4 h-4 text-emerald-600 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            @endif
        </a>

        <a href="{{ route('language.switch', 'en') }}"
           class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors {{ $currentLocale === 'en' ? 'font-semibold text-emerald-600 bg-emerald-50' : '' }}">
            <span class="text-base">🇬🇧</span>
            <span>English</span>
            @if($currentLocale === 'en')
                <svg class="w-4 h-4 text-emerald-600 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            @endif
        </a>
    </div>
</div>
