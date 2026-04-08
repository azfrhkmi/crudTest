<x-app-layout>
    <x-slot name="header">
        <h2 class="nike-heading text-2xl">
            {{ __('Client Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 font-bold" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Add Product Card -->
            <div class="nike-card bg-gray-50">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">Add New Product</h3>
                <form action="{{ route('client.products.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase">Product Name</label>
                            <input type="text" name="name" class="nike-input mt-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase">Initial Sold Quantity</label>
                            <input type="number" name="sold_quantity" class="nike-input mt-2" value="0" min="0">
                        </div>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="nike-btn">Add Product</button>
                    </div>
                </form>
            </div>

            <!-- Metrics Card -->
            <div class="nike-card flex flex-col md:flex-row items-center justify-between text-center md:text-left bg-black text-white p-12">
                <div>
                    <h3 class="text-3xl font-black uppercase tracking-tight text-gray-300">Total Products Sold</h3>
                    <p class="mt-2 text-sm uppercase font-bold tracking-widest text-gray-500">From Your Inventory</p>
                </div>
                <div class="mt-6 md:mt-0 text-6xl font-black tracking-tighter text-[#E4FF00]">
                    {{ number_format($totalSoldQuantity) }}
                </div>
            </div>

            <!-- Products Table -->
            <div class="nike-card">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">Product Breakdown</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="border-2 border-black p-6 flex flex-col justify-between hover:bg-gray-50 hover:scale-[1.02] transition-transform duration-300">
                        <div class="text-xl font-bold uppercase tracking-tight">{{ $product->name }}</div>
                        <div class="mt-4 text-sm font-bold text-gray-500 uppercase">Sold</div>
                        <div class="text-3xl font-black text-black">{{ number_format($product->sold_quantity) }}</div>
                    </div>
                    @endforeach
                </div>
                @if(count($products) === 0)
                <div class="text-center py-12 text-gray-400 font-bold uppercase text-xl">No products tracked yet.</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
