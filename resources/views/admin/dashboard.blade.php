<x-app-layout>
    <x-slot name="header">
        <h2 class="nike-heading text-2xl">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 font-bold" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 font-bold mb-6" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Add Client -->
            <div class="nike-card bg-gray-50">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">Create New Client</h3>
                <form action="{{ route('admin.clients.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase">Username</label>
                            <input type="text" name="username" class="nike-input mt-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase">Password</label>
                            <input type="password" name="password" class="nike-input mt-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase">Phone Number</label>
                            <input type="text" name="phone_number" class="nike-input mt-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 uppercase">Address</label>
                            <input type="text" name="address" class="nike-input mt-2" required>
                        </div>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="nike-btn">Add Client</button>
                    </div>
                </form>
            </div>

            <!-- Manage Clients -->
            <div class="nike-card">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">Manage Client Accounts</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-black text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Address</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 font-medium text-black">
                            @foreach ($clients as $client)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Update Client Form inline -->
                                <form action="{{ route('admin.clients.update', $client) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" name="username" value="{{ $client->username }}" class="nike-input w-full">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" name="phone_number" value="{{ $client->phone_number }}" class="nike-input w-full">
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="text" name="address" value="{{ $client->address }}" class="nike-input w-full">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap space-y-2 lg:space-y-0 lg:space-x-2">
                                        <button type="submit" class="nike-btn-outline px-4 py-2 text-sm">Save</button>
                                </form>
                                        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this account?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nike-btn-danger px-4 py-2 text-sm">Remove</button>
                                        </form>
                                    </td>
                            </tr>
                            @endforeach
                            @if(count($clients) === 0)
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center font-bold text-gray-500 uppercase">No Client Accounts found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
