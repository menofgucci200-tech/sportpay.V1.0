<x-admin-layout>
    <x-slot name="header">Gestion des Athlètes</x-slot>

    <div x-data="{
        showModal: false,
        sports: {{ $sports->toJson() }},
        federations: {{ $federations->toJson() }},
        clubs: {{ $clubs->toJson() }},
        selectedSportId: '',
        get filteredFederations() {
            if (!this.selectedSportId) return [];
            return this.federations.filter(f => f.sport_id == this.selectedSportId);
        },
        get filteredClubs() {
            if (!this.selectedSportId) return [];
            return this.clubs.filter(c => c.sport_id == this.selectedSportId);
        },
        openCreateModal() {
            this.selectedSportId = '';
            this.showModal = true;
        }
    }">

        <!-- Header Actions -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Tous les Athlètes</h3>
                <p class="text-sm text-gray-500">Inscrivez et gérez les athlètes de la plateforme.</p>
            </div>
            <button @click="openCreateModal()"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium shadow-sm transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Inscrire un athlète
            </button>
        </div>

        <!-- Success / Error alerts -->
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 text-sm font-medium flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Athletes Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4">Athlète</th>
                            <th class="px-6 py-4">Contact</th>
                            <th class="px-6 py-4">Sport</th>
                            <th class="px-6 py-4">Club / Fédération</th>
                            <th class="px-6 py-4">Inscrit le</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($athletes as $athlete)
                            <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm uppercase shrink-0">
                                            {{ substr($athlete->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $athlete->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $athlete->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $athlete->phone ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($athlete->sport)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                                            style="background-color: {{ $athlete->sport->theme_color }}20; color: {{ $athlete->sport->theme_color }};">
                                            {{ $athlete->sport->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-700">
                                        @if($athlete->club)
                                            <p class="font-medium">{{ $athlete->club->name }}</p>
                                        @endif
                                        @if($athlete->federation)
                                            <p class="text-xs text-gray-400">{{ $athlete->federation->name }}</p>
                                        @endif
                                        @if(!$athlete->club && !$athlete->federation)
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">
                                    {{ $athlete->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.athletes.destroy', $athlete) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Supprimer cet athlète ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800 transition-colors text-sm">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3 text-gray-400">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <p class="font-medium">Aucun athlète enregistré</p>
                                        <p class="text-sm">Cliquez sur "Inscrire un athlète" pour commencer.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-200">
                {{ $athletes->links() }}
            </div>
        </div>

        <!-- Create Athlete Modal -->
        <div x-show="showModal"
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">

                <!-- Backdrop -->
                <div x-show="showModal"
                     x-transition.opacity
                     @click="showModal = false"
                     class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-50 backdrop-blur-sm"
                     aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal Panel -->
                <div x-show="showModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6 border border-gray-100">

                    <!-- Modal Header -->
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="text-xl font-bold text-gray-900" id="modal-title">Inscrire un Athlète</h3>
                        <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.athletes.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">

                            <!-- Identité -->
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nom complet <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" required value="{{ old('name') }}"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm"
                                        placeholder="Jean Konan">
                                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm"
                                        placeholder="+225 07 00 00 00">
                                </div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Adresse e-mail <span class="text-red-500">*</span></label>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm"
                                    placeholder="athlete@example.com">
                                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Sport -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Sport <span class="text-red-500">*</span></label>
                                <select name="sport_id" x-model="selectedSportId" required
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                                    <option value="">Sélectionnez un sport</option>
                                    @foreach($sports as $sport)
                                        <option value="{{ $sport->id }}">{{ $sport->name }}</option>
                                    @endforeach
                                </select>
                                @error('sport_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Federation (filtrée par sport) -->
                            <div x-show="selectedSportId" x-transition>
                                <label class="block text-sm font-medium text-gray-700">
                                    Fédération <span class="text-gray-400 text-xs">(Optionnel)</span>
                                </label>
                                <select name="federation_id"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                                    <option value="">Aucune fédération</option>
                                    <template x-for="fed in filteredFederations" :key="fed.id">
                                        <option :value="fed.id" x-text="fed.name"></option>
                                    </template>
                                </select>
                                <p x-show="filteredFederations.length === 0" class="mt-1 text-xs text-amber-600">
                                    Aucune fédération liée à ce sport.
                                </p>
                            </div>

                            <!-- Club (filtré par sport) -->
                            <div x-show="selectedSportId" x-transition>
                                <label class="block text-sm font-medium text-gray-700">
                                    Club <span class="text-gray-400 text-xs">(Optionnel)</span>
                                </label>
                                <select name="club_id"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                                    <option value="">Aucun club</option>
                                    <template x-for="club in filteredClubs" :key="club.id">
                                        <option :value="club.id" x-text="club.name"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Mot de passe -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mot de passe temporaire <span class="text-red-500">*</span></label>
                                <input type="password" name="password" required minlength="8"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm"
                                    placeholder="••••••••">
                                <p class="mt-1 text-xs text-gray-400">L'athlète pourra le modifier depuis son profil.</p>
                                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-6 flex flex-row-reverse gap-3">
                            <button type="submit"
                                class="inline-flex justify-center rounded-lg border border-transparent px-5 py-2.5 bg-emerald-600 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-colors">
                                Inscrire l'athlète
                            </button>
                            <button type="button" @click="showModal = false"
                                class="inline-flex justify-center rounded-lg border border-gray-300 px-5 py-2.5 bg-white text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>
