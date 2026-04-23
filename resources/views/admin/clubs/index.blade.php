<x-admin-layout>
    <x-slot name="header">
        Clubs Management
    </x-slot>

    <div x-data="{ 
        showModal: false, 
        editMode: false,
        sports: {{ $sports->toJson() }},
        federations: {{ $federations->toJson() }},
        form: {
            id: null,
            name: '',
            sport_id: '',
            federation_id: '',
            primary_color: '',
            secondary_color: ''
        },
        get filteredFederations() {
            if (!this.form.sport_id) return [];
            return this.federations.filter(f => f.sport_id == this.form.sport_id);
        },
        openCreateModal() {
            this.editMode = false;
            this.form.id = null;
            this.form.name = '';
            this.form.sport_id = '';
            this.form.federation_id = '';
            this.form.primary_color = '';
            this.form.secondary_color = '';
            this.showModal = true;
        },
        openEditModal(club) {
            this.editMode = true;
            this.form.id = club.id;
            this.form.name = club.name;
            this.form.sport_id = club.sport_id;
            this.form.federation_id = club.federation_id;
            this.form.primary_color = club.primary_color;
            this.form.secondary_color = club.secondary_color;
            this.showModal = true;
        }
    }">
        
        <!-- Header Actions -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">All Clubs</h3>
                <p class="text-sm text-gray-500">Manage sports clubs and their settings.</p>
            </div>
            <button @click="openCreateModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium shadow-sm transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Add Club
            </button>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-4">Club Name</th>
                            <th scope="col" class="px-6 py-4">Sport</th>
                            <th scope="col" class="px-6 py-4">Federation</th>
                            <th scope="col" class="px-6 py-4">Theme Colors</th>
                            <th scope="col" class="px-6 py-4">Athletes</th>
                            <th scope="col" class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clubs as $club)
                            <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-900 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center font-bold text-gray-600">
                                        {{ substr($club->name, 0, 1) }}
                                    </div>
                                    {{ $club->name }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($club->sport)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" style="background-color: {{ $club->sport->theme_color }}20; color: {{ $club->sport->theme_color }};">
                                            {{ $club->sport->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    {{ $club->federation ? $club->federation->name : 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        @if($club->primary_color)
                                            <span class="w-6 h-6 rounded-full shadow-inner border border-gray-200" style="background-color: {{ $club->primary_color }}" title="Primary"></span>
                                        @endif
                                        @if($club->secondary_color)
                                            <span class="w-6 h-6 rounded-full shadow-inner border border-gray-200" style="background-color: {{ $club->secondary_color }}" title="Secondary"></span>
                                        @endif
                                        @if(!$club->primary_color && !$club->secondary_color)
                                            <span class="text-xs text-gray-400">Inherited</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full font-medium">{{ $club->users_count }}</span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <button @click="openEditModal({{ json_encode($club) }})" class="font-medium text-blue-600 hover:text-blue-800 transition-colors">Edit</button>
                                    <form action="{{ route('admin.clubs.destroy', $club) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this club?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-800 transition-colors">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    No clubs found. Create one to get started.
                                </td>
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
        <div x-show="showModal" 
             style="display: none;" 
             class="fixed inset-0 z-50 overflow-y-auto" 
             aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                
                <div x-show="showModal" 
                     x-transition.opacity 
                     @click="showModal = false"
                     class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-50 backdrop-blur-sm" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6 border border-gray-100">
                    
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="text-xl font-bold text-gray-900" id="modal-title" x-text="editMode ? 'Edit Club' : 'Create Club'"></h3>
                        <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <form :action="editMode ? '/admin/clubs/' + form.id : '{{ route('admin.clubs.store') }}'" method="POST">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Club Name</label>
                                <input type="text" name="name" id="name" x-model="form.name" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                            </div>

                            {{-- Sport Selection --}}
                            <div>
                                <label for="sport_id" class="block text-sm font-medium text-gray-700">Sport <span class="text-red-500">*</span></label>
                                <select name="sport_id" id="sport_id" x-model="form.sport_id" required
                                    x-on:change="form.federation_id = ''"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                                    <option value="">Select a sport</option>
                                    @foreach($sports as $sport)
                                        <option value="{{ $sport->id }}">{{ $sport->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Federation (filtered by sport) --}}
                            <div x-show="form.sport_id" x-transition>
                                <label for="federation_id" class="block text-sm font-medium text-gray-700">Fédération <span class="text-gray-400 text-xs">(Optionnel)</span></label>
                                <select name="federation_id" id="federation_id" x-model="form.federation_id"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                                    <option value="">Aucune fédération</option>
                                    <template x-for="fed in filteredFederations" :key="fed.id">
                                        <option :value="fed.id" x-text="fed.name"></option>
                                    </template>
                                </select>
                                <p x-show="form.sport_id && filteredFederations.length === 0" class="mt-1 text-xs text-amber-600">Aucune fédération liée à ce sport pour l'instant.</p>
                            </div>

                            <template x-if="!editMode">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">Login Email</label>
                                        <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm" placeholder="contact@club.com">
                                    </div>
                                    <div>
                                        <label for="password" class="block text-sm font-medium text-gray-700">Access Code (Password)</label>
                                        <input type="password" name="password" id="password" required minlength="6" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm" placeholder="••••••••">
                                    </div>
                                </div>
                            </template>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="primary_color" class="block text-sm font-medium text-gray-700">Primary Color (Hex)</label>
                                    <div class="mt-1 flex rounded-lg shadow-sm">
                                        <input type="color" x-model="form.primary_color" class="h-10 w-10 p-1 border border-gray-300 rounded-l-lg bg-gray-50">
                                        <input type="text" name="primary_color" id="primary_color" x-model="form.primary_color" placeholder="Optional" class="block w-full rounded-none rounded-r-lg border-l-0 border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm uppercase">
                                    </div>
                                </div>
                                <div>
                                    <label for="secondary_color" class="block text-sm font-medium text-gray-700">Secondary Color (Hex)</label>
                                    <div class="mt-1 flex rounded-lg shadow-sm">
                                        <input type="color" x-model="form.secondary_color" class="h-10 w-10 p-1 border border-gray-300 rounded-l-lg bg-gray-50">
                                        <input type="text" name="secondary_color" id="secondary_color" x-model="form.secondary_color" placeholder="Optional" class="block w-full rounded-none rounded-r-lg border-l-0 border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm uppercase">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 sm:mt-8 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent px-4 py-2 bg-emerald-600 text-base font-medium text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors" x-text="editMode ? 'Save Changes' : 'Create Club'"></button>
                            <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 px-4 py-2 bg-white text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
