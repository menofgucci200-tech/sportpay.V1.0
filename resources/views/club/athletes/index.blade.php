<x-organization-layout>
    <x-slot name="header">Gestion des Athlètes du Club</x-slot>

    <div x-data="{
        showModal: false,
        isEditing: false,
        athleteId: '',
        formAction: '',
        formData: {
            name: '',
            email: '',
            phone: '',
        },
        openCreateModal() {
            this.isEditing = false;
            this.athleteId = '';
            this.formData = { name: '', email: '', phone: '' };
            this.formAction = '{{ route("club.athletes.store") }}';
            this.showModal = true;
        },
        openEditModal(athlete) {
            this.isEditing = true;
            this.athleteId = athlete.id;
            this.formData = {
                name: athlete.name,
                email: athlete.email,
                phone: athlete.phone || '',
            };
            this.formAction = '/club/athletes/' + athlete.id;
            this.showModal = true;
        }
    }">

    <!-- Header Actions -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Mes Athlètes</h3>
            <p class="text-sm text-gray-500">Gérez les sportifs inscrits dans votre club.</p>
        </div>
        <button @click="openCreateModal()"
            class="bg-brand-primary hover:bg-brand-secondary text-white px-4 py-2 rounded-lg font-medium shadow-sm transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Inscrire un athlète
        </button>
    </div>

    <!-- Athletes Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Athlète</th>
                        <th class="px-6 py-4">Contact</th>
                        <th class="px-6 py-4">Date d'inscription</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($athletes as $athlete)
                        <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-brand-primary/10 text-brand-primary flex items-center justify-center font-bold text-sm uppercase shrink-0">
                                        {{ substr($athlete->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $athlete->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $athlete->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ $athlete->phone ?? '—' }}</td>
                            <td class="px-6 py-4 text-xs text-gray-400">{{ $athlete->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right flex justify-end gap-3">
                                <button @click="openEditModal({{ $athlete->toJson() }})" class="font-medium text-brand-primary hover:text-brand-secondary transition-colors text-sm">
                                    Modifier
                                </button>
                                <form action="{{ route('club.athletes.destroy', $athlete) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Voulez-vous vraiment retirer cet athlète du club ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800 transition-colors text-sm">
                                        Retirer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">Aucun athlète trouvé dans votre club.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ $athletes->links() }}
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" role="dialog">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div x-show="showModal" x-transition.opacity @click="showModal = false" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 border border-gray-100 overflow-hidden">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-xl font-bold text-gray-900" x-text="isEditing ? 'Modifier l\'athlète' : 'Inscrire un athlète au club'"></h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="formAction" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="isEditing"><input type="hidden" name="_method" value="PUT"></template>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom Complet *</label>
                        <input type="text" name="name" required x-model="formData.name" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email *</label>
                        <input type="email" name="email" required x-model="formData.email" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                        <input type="tel" name="phone" x-model="formData.phone" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            <span x-text="isEditing ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe provisoire *'"></span>
                        </label>
                        <input type="password" name="password" :required="!isEditing" minlength="8" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                    </div>

                    <div class="mt-6 flex flex-row-reverse gap-3">
                        <button type="submit" class="px-5 py-2.5 bg-brand-primary text-white rounded-lg font-semibold shadow-sm hover:bg-brand-secondary transition-colors" x-text="isEditing ? 'Mettre à jour' : 'Inscrire'"></button>
                        <button type="button" @click="showModal = false" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>
</x-organization-layout>
