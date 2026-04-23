{{-- Shared publication management component for clubs and federations --}}
@props([
    'publications',
    'storeRoute',
    'updateRouteName',
    'deleteRouteName',
    'entityLabel' => 'Organisation',
    'showPublisher' => false,
])

<div x-data="{
    showModal: false,
    editMode: false,
    form: {
        id: null,
        title: '',
        description: '',
        type: 'announcement',
        amount: '',
        currency: 'XOF',
        due_date: '',
        is_active: true,
    },
    openCreate() {
        this.editMode = false;
        this.form = { id: null, title: '', description: '', type: 'announcement', amount: '', currency: 'XOF', due_date: '', is_active: true };
        this.showModal = true;
    },
    openEdit(pub) {
        this.editMode = true;
        this.form = { id: pub.id, title: pub.title, description: pub.description ?? '', type: pub.type, amount: pub.amount ?? '', currency: pub.currency ?? 'XOF', due_date: pub.due_date ?? '', is_active: pub.is_active };
        this.showModal = true;
    }
}">

    {{-- Section Header --}}
    <div class="flex justify-between items-center mb-5">
        <div>
            <h3 class="text-lg font-bold text-gray-900">Mes Publications & Actions</h3>
            <p class="text-sm text-gray-500">Publiez des demandes de paiement, des événements ou des annonces pour vos athlètes.</p>
        </div>
        <button @click="openCreate()"
            class="flex items-center gap-2 bg-brand-primary hover:bg-brand-secondary text-white px-4 py-2 rounded-lg font-medium shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Nouvelle Publication
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Publications Table --}}
    @if($publications->count() > 0)
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3">Titre</th>
                            @if($showPublisher)
                                <th class="px-4 py-3">Émetteur</th>
                            @endif
                            <th class="px-4 py-3">Type d'action</th>
                            <th class="px-4 py-3">Montant</th>
                            <th class="px-4 py-3">Date d'échéance</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($publications as $pub)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    <span class="mr-1">{{ $pub->typeIcon() }}</span>
                                    {{ $pub->title }}
                                </td>
                                @if($showPublisher)
                                    <td class="px-4 py-3 text-xs text-gray-500">
                                        {{ $pub->publisher->name ?? 'Système' }}
                                    </td>
                                @endif
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $pub->typeBadgeClass() }}">
                                        {{ $pub->typeLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-700">
                                    {{ $pub->amount ? $pub->formattedAmount() : '—' }}
                                </td>
                                <td class="px-4 py-3 text-gray-500">
                                    {{ $pub->due_date ? $pub->due_date->format('d/m/Y') : '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($pub->is_active)
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Actif</span>
                                    @else
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Brouillon</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <button @click="openEdit({{ json_encode(['id' => $pub->id, 'title' => $pub->title, 'description' => $pub->description, 'type' => $pub->type, 'amount' => $pub->amount, 'currency' => $pub->currency, 'due_date' => $pub->due_date?->format('Y-m-d'), 'is_active' => $pub->is_active]) }})"
                                        class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                        {{ __('app.edit') }}
                                    </button>
                                    <form action="{{ route($deleteRouteName, $pub) }}" method="POST" class="inline"
                                        onsubmit="return confirm('{{ __('app.pub_delete_confirm') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition-colors">{{ __('app.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($publications->hasPages())
                <div class="p-4 border-t border-gray-100">{{ $publications->links() }}</div>
            @endif
        </div>
    @else
        <div class="text-center py-16 border-2 border-dashed border-gray-200 rounded-xl">
            <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
            </svg>
            <p class="text-gray-500 font-medium">{{ __('app.pub_none') }}</p>
            <p class="text-gray-400 text-sm mt-1">{{ __('app.pub_none_desc') }}</p>
        </div>
    @endif

    {{-- Create / Edit Modal --}}
    <div x-show="showModal" style="display:none;" class="fixed inset-0 z-50 overflow-y-auto" role="dialog">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div x-show="showModal" x-transition.opacity @click="showModal = false"
                class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm"></div>

            <div x-show="showModal"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 border border-gray-100">

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-xl font-bold text-gray-900"
                        x-text="editMode ? '{{ __('app.pub_edit') }}' : '{{ __('app.pub_new') }}'"></h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form :action="editMode ? '{{ url($updateRouteName) }}/' + form.id : '{{ $storeRoute }}'" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                    {{-- Title --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.pub_title') }} *</label>
                        <input type="text" name="title" x-model="form.title" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm"
                            placeholder="{{ __('app.pub_title_placeholder') }}">
                    </div>

                    {{-- Type --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.pub_type') }} *</label>
                        <select name="type" x-model="form.type" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                            <option value="payment">💰 {{ __('app.pub_type_payment') }}</option>
                            <option value="event">📅 {{ __('app.pub_type_event') }}</option>
                            <option value="announcement">📢 {{ __('app.pub_type_announcement') }}</option>
                        </select>
                    </div>

                    {{-- Amount (only for payment) --}}
                    <div x-show="form.type === 'payment'" x-transition>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.pub_amount') }} *</label>
                        <div class="flex rounded-lg shadow-sm">
                            <input type="number" name="amount" x-model="form.amount" min="0" step="100"
                                :required="form.type === 'payment'"
                                class="flex-1 rounded-l-lg border-gray-300 focus:border-brand-primary focus:ring-brand-primary sm:text-sm"
                                placeholder="5000">
                            <select name="currency" x-model="form.currency"
                                class="rounded-r-lg border-l-0 border-gray-300 focus:border-brand-primary focus:ring-brand-primary sm:text-sm bg-gray-50 pl-3 pr-8">
                                <option>XOF</option>
                                <option>EUR</option>
                                <option>USD</option>
                            </select>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.pub_description') }}</label>
                        <textarea name="description" x-model="form.description" rows="3"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm"
                            placeholder="{{ __('app.pub_description_placeholder') }}"></textarea>
                    </div>

                    {{-- Due Date --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.pub_due_date') }}</label>
                        <input type="date" name="due_date" x-model="form.due_date"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary sm:text-sm">
                    </div>

                    {{-- Active Toggle --}}
                    <div class="flex items-center gap-3 pt-1">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-brand-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-primary"></div>
                        </label>
                        <span class="text-sm font-medium text-gray-700">{{ __('app.pub_publish_now') }}</span>
                    </div>

                    {{-- Actions --}}
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="showModal = false"
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium transition-colors">
                            {{ __('app.cancel') }}
                        </button>
                        <button type="submit"
                            class="px-6 py-2 rounded-lg bg-brand-primary text-white hover:bg-brand-secondary font-medium shadow-sm transition-colors"
                            x-text="editMode ? '{{ __('app.save_changes') }}' : '{{ __('app.pub_publish') }}'">
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
