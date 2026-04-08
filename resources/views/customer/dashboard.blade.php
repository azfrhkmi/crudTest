<x-app-layout>
    <x-slot name="header">
        <h2 class="nike-heading text-2xl">
            {{ __('Customer Storefront') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 font-bold" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="nike-card flex flex-col md:flex-row items-center justify-between text-center md:text-left bg-black text-white p-12">
                <div>
                    <h3 class="text-3xl font-black uppercase tracking-tight text-gray-300">Shop Products</h3>
                    <p class="mt-2 text-sm uppercase font-bold tracking-widest text-gray-500">From verified sellers</p>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="nike-card">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="border-2 border-black p-6 flex flex-col justify-between hover:bg-gray-50 hover:scale-[1.02] transition-transform duration-300 relative">
                        <div>
                            <div class="text-xl font-bold uppercase tracking-tight">{{ $product->name }}</div>
                            <div class="mt-2 text-xs font-bold text-gray-500 uppercase">Seller: {{ $product->user->username ?? 'Unknown' }}</div>
                        </div>
                        
                        <div class="mt-6 flex justify-between items-end">
                            <form action="{{ route('customer.products.buy', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="nike-btn-outline border-2 px-6 py-2 text-sm bg-[#E4FF00] hover:bg-black hover:text-[#E4FF00] transition-colors duration-300">BUY NOW</button>
                            </form>
                            <div class="text-sm font-black text-gray-500 text-right">🔥 {{ number_format($product->sold_quantity) }} Sold</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if(count($products) === 0)
                <div class="text-center py-12 text-gray-400 font-bold uppercase text-xl">No products available yet.</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
