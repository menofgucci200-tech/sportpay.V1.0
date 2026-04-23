<x-organization-layout>
    <x-slot name="header">
        {{ __('app.pub_my_publications') }}
    </x-slot>

    <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6">
        <x-publications-manager
            :publications="$publications"
            :store-route="route('federation.publications.store')"
            update-route-name="federation/publications"
            :delete-route-name="'federation.publications.destroy'"
        />
    </div>
</x-organization-layout>
