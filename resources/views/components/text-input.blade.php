@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-lg shadow-sm transition-colors duration-200 block w-full sm:text-sm py-2.5 px-3 hover:border-emerald-400']) }}>
