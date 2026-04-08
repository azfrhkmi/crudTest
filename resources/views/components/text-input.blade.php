@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 shadow-sm focus:border-black focus:ring-black rounded-md font-medium text-gray-900 bg-gray-50 py-3 px-4 w-full']) }}>
