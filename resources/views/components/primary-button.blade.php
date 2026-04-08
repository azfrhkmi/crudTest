<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-bold uppercase tracking-wider rounded-md text-white bg-black hover:bg-gray-800 transition-all duration-300 ease-in-out transform hover:scale-105 active:scale-95 cursor-pointer focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
