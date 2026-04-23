<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="phone" :value="__('Phone Number')" />
                <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full" :value="old('phone', $user->phone)" autocomplete="tel" placeholder="+225 00 00 00 00" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-primary">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <hr class="border-gray-200">

        <h3 class="text-md font-medium text-gray-900 mt-6 mb-4">Sport & Affiliation</h3>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
            <!-- Sport Selection -->
            <div>
                <x-input-label for="sport_id" :value="__('Sport')" />
                <select id="sport_id" name="sport_id" class="border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-lg shadow-sm transition-colors duration-200 block w-full sm:text-sm py-2.5 px-3 hover:border-brand-primary mt-1">
                    <option value="">Select your sport</option>
                    @foreach($sports as $sport)
                        <option value="{{ $sport->id }}" {{ old('sport_id', $user->sport_id) == $sport->id ? 'selected' : '' }}>
                            {{ $sport->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('sport_id')" />
            </div>

            <!-- Federation Selection -->
            <div>
                <x-input-label for="federation_id" :value="__('Federation')" />
                <select id="federation_id" name="federation_id" class="border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-lg shadow-sm transition-colors duration-200 block w-full sm:text-sm py-2.5 px-3 hover:border-brand-primary mt-1">
                    <option value="">No Federation</option>
                    @foreach($federations as $fed)
                        <option value="{{ $fed->id }}" {{ old('federation_id', $user->federation_id) == $fed->id ? 'selected' : '' }}>
                            {{ $fed->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('federation_id')" />
            </div>

            <!-- Club Selection -->
            <div>
                <x-input-label for="club_id" :value="__('Club')" />
                <select id="club_id" name="club_id" class="border-gray-300 focus:border-brand-primary focus:ring-brand-primary rounded-lg shadow-sm transition-colors duration-200 block w-full sm:text-sm py-2.5 px-3 hover:border-brand-primary mt-1">
                    <option value="">Independent (No Club)</option>
                    @foreach($clubs as $club)
                        <option value="{{ $club->id }}" {{ old('club_id', $user->club_id) == $club->id ? 'selected' : '' }}>
                            {{ $club->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('club_id')" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
            <x-primary-button class="bg-brand-primary hover:bg-brand-secondary focus:ring-brand-primary">{{ __('Save Changes') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium"
                >{{ __('Saved successfully.') }}</p>
            @endif
        </div>
    </form>
</section>
