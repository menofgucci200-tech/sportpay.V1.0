<x-admin-layout>
    <x-slot name="header">{{ __('app.pub_my_publications') }}</x-slot>

    <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-800">{{ __('app.pub_actions_announcements') }}</h3>
                <p class="text-sm text-gray-500">Gérez les annonces globales ou surveillez les publications des clubs et fédérations.</p>
            </div>
        </div>

        <x-publications-manager
            :publications="$publications"
            :store-route="route('admin.publications.store')"
            update-route-name="admin/publications"
            :delete-route-name="'admin.publications.destroy'"
            :show-publisher="true"
        />
    </div>
</x-admin-layout>
