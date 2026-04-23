<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data="{ 
        sports: {{ $sports->toJson() }}, 
        selectedSportId: '{{ old('sport_id') }}',
        get activeFederations() { 
            const sport = this.sports.find(s => s.id == this.selectedSportId);
            return sport ? sport.federations : [];
        },
        get activeClubs() { 
            const sport = this.sports.find(s => s.id == this.selectedSportId);
            return sport ? sport.clubs : [];
        }
    }">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Name -->
            <div class="group">
                <x-input-label for="name" :value="__('Full Name')" class="group-focus-within:text-emerald-600 transition-colors" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Phone Number -->
            <div class="group">
                <x-input-label for="phone" :value="__('Phone Number')" class="group-focus-within:text-emerald-600 transition-colors" />
                <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')" autocomplete="tel" placeholder="+225 00 00 00 00" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>

        <!-- Email Address -->
        <div class="group">
            <x-input-label for="email" :value="__('Email Address')" class="group-focus-within:text-emerald-600 transition-colors" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Sport & Club -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Sport Selection -->
            <div class="group">
                <x-input-label for="sport_id" :value="__('Sport')" class="group-focus-within:text-emerald-600 transition-colors" />
                <select x-model="selectedSportId" name="sport_id" id="sport_id" required class="border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-lg shadow-sm transition-colors duration-200 block w-full sm:text-sm py-2.5 px-3 hover:border-emerald-400 mt-1">
                    <option value="">Select your sport</option>
                    <template x-for="sport in sports" :key="sport.id">
                        <option :value="sport.id" x-text="sport.name"></option>
                    </template>
                </select>
                <x-input-error :messages="$errors->get('sport_id')" class="mt-2" />
            </div>

            <!-- Club -->
            <div class="group">
                <x-input-label for="club_id" :value="__('Club (Optionnel)')" class="group-focus-within:text-emerald-600 transition-colors" />
                <select name="club_id" id="club_id" class="border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-lg shadow-sm transition-colors duration-200 block w-full sm:text-sm py-2.5 px-3 hover:border-emerald-400 mt-1" :disabled="!selectedSportId">
                    <option value="" x-text="selectedSportId ? (activeClubs.length ? 'Choisir un club...' : 'Aucun club pour ce sport') : 'Sélectionnez d\'abord un sport'"></option>
                    <template x-for="club in activeClubs" :key="club.id">
                        <option :value="club.id" x-text="club.name" :selected="club.id == '{{ old('club_id') }}'"></option>
                    </template>
                </select>
                <x-input-error :messages="$errors->get('club_id')" class="mt-2" />
            </div>
        </div>

        <!-- Federation -->
        <div class="group">
            <x-input-label for="federation_id" :value="__('Fédération (Optionnelle)')" class="group-focus-within:text-emerald-600 transition-colors" />
            <select name="federation_id" id="federation_id" class="border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-lg shadow-sm transition-colors duration-200 block w-full sm:text-sm py-2.5 px-3 hover:border-emerald-400 mt-1" :disabled="!selectedSportId">
                <option value="" x-text="selectedSportId ? (activeFederations.length ? 'Choisir une fédération...' : 'Aucune fédération pour ce sport') : 'Sélectionnez d\'abord un sport'"></option>
                <template x-for="fed in activeFederations" :key="fed.id">
                    <option :value="fed.id" x-text="fed.name" :selected="fed.id == '{{ old('federation_id') }}'"></option>
                </template>
            </select>
            <x-input-error :messages="$errors->get('federation_id')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Password -->
            <div class="group">
                <x-input-label for="password" :value="__('Password')" class="group-focus-within:text-emerald-600 transition-colors" />

                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="group">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="group-focus-within:text-emerald-600 transition-colors" />

                <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="mt-8">
            <x-primary-button class="w-full justify-center text-lg py-3">
                {{ __('Create Account') }}
            </x-primary-button>
        </div>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-emerald-600 hover:text-emerald-500 hover:underline transition-colors">
                Sign in instead
            </a>
        </p>
    </form>
</x-guest-layout>
