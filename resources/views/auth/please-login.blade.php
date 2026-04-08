<x-guest-layout>
    <div class="mb-4 text-sm text-gray-500 uppercase font-black text-center text-xl tracking-widest text-[#F53003]">
        {{ __('Restricted Area') }}
    </div>

    <div class="mb-4 font-bold text-gray-600 text-center">
        {{ __('It looks like you have logged out. For your security, this page cannot be accessed until you authorize again.') }}
    </div>

    <div class="flex items-center justify-center mt-6">
        <a href="{{ route('login') }}" class="nike-btn text-lg w-full">
            {{ __('Go back to Login') }}
        </a>
    </div>
</x-guest-layout>
