<x-organization-layout>
    <x-slot name="header">Gestion des Clubs</x-slot>

    <div x-data="{
        showModal: false,
        isEditing: false,
        clubId: '',
        formAction: '',
        formData: {
            name: '',
            email: '',
            password: '',
            primary_color: '',
            secondary_color: '',
        },
        openCreateModal() {
            this.isEditing = false;
            this.clubId = '';
            this.formData = { name: '', email: '', password: '', primary_color: '', secondary_color: '' };
            this.formAction = '{{ route("federation.clubs.store") }}';
            this.showModal = true;
        },
        openEditModal(club) {
            this.isEditing = true;
            this.clubId = club.id;
            this.formData = {
                name: club.name,
                email: '', // Not shown for edit in this simplified version
                password: '',
                primary_color: club.primary_color || '',
                secondary_color: club.secondary_color || '',
            };
            this.formAction = '/federation/clubs/' + club.id;
            this.showModal = true;
        }
    }">

    <!-- Header Actions -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Mes Clubs Affiliés</h3>
            <p class="text-sm text-gray-500">Gérez les clubs de votre discipline et créez de nouvelles structures.</p>
        </div>
        <button @click="openCreateModal()"
            class="bg-brand-primary hover:bg-brand-secondary text-white px-4 py-2 rounded-lg font-medium shadow-sm transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Ajouter un club
        </button>
    </div>

    <!-- Clubs Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Club</th>
                        <th class="px-6 py-4">Athlètes</th>
                        <th class="px-6 py-4">Thème</th>
                        <th class="px-6 py-4">Date de création</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clubs as $club)
                        <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center font-bold text-gray-600 uppercase">
                                        {{ substr($club->name, 0, 1) }}
                                    </div>
                                    <span class="font-semibold text-gray-900">{{ $club->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-brand-primary/10 text-brand-primary px-2.5 py-1 rounded-full font-medium">
                                    {{ $club->users_count }} athlètes
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-1.5">
                                    <div class="w-5 h-5 rounded-full border shadow-sm" style="background-color: {{ $club->primary_color ?? '#ddd' }}"></div>
                                    <div class="w-5 h-5 rounded-full border shadow-sm" style="background-color: {{ $club->secondary_color ?? '#eee' }}"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-400">{{ $club->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right flex justify-end gap-3">
                                <button @click="openEditModal({{ $club->toJson() }})" class="font-medium text-brand-primary hover:text-brand-secondary transition-colors text-sm">
                                    Modifier
                                </button>
                                <form action="{{ route('federation.clubs.destroy', $club) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce club et tous ses accès ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800 transition-colors text-sm">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">Aucun club affilié trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ $clubs->links() }}
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" role="dialog">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div x-show="showModal" x-transition.opacity @click="showModal = false" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 border border-gray-100">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-xl font-bold text-gray-900" x-text="isEditing ? 'Modifier le club' : 'Ajouter un nouveau club'"></h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="formAction" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="isEditing"><input type="hidden" name="_method" value="PUT"></template>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom du Club *</label>
                        <input type="text" name="name" required x-model="formData.name" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                    </div>

                    <template x-if="!isEditing">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Admin *</label>
                                <input type="email" name="email" required x-model="formData.email" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Code d'accès *</label>
                                <input type="password" name="password" required minlength="6" x-model="formData.password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                            </div>
                        </div>
                    </template>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Couleur Primaire</label>
                            <input type="color" name="primary_color" x-model="formData.primary_color" class="mt-1 block w-full h-10 rounded-lg border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Couleur Secondaire</label>
                            <input type="color" name="secondary_color" x-model="formData.secondary_color" class="mt-1 block w-full h-10 rounded-lg border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div class="mt-6 flex flex-row-reverse gap-3">
                        <button type="submit" class="px-5 py-2.5 bg-brand-primary text-white rounded-lg font-semibold shadow-sm hover:bg-brand-secondary transition-colors" x-text="isEditing ? 'Sauvegarder' : 'Créer le club'"></button>
                        <button type="button" @click="showModal = false" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>
</x-organization-layout>
