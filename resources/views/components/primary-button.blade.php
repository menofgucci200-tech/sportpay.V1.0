<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex justify-center items-center py-3 px-6 border border-transparent rounded-lg shadow-md text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transform transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0']) }}>
    {{ $slot }}
</button>
