<x-app-layout>
    <x-slot name="header">
        <h2 class="nike-heading text-2xl">
            {{ __('Superadmin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 font-bold" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Manage Admins -->
            <div class="nike-card">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">Manage Admin Accounts</h3>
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
                            @foreach ($admins as $admin)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Update Admin Form inline -->
                                <form action="{{ route('superadmin.admins.update', $admin) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" name="username" value="{{ $admin->username }}" class="nike-input w-full">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" name="phone_number" value="{{ $admin->phone_number }}" class="nike-input w-full">
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="text" name="address" value="{{ $admin->address }}" class="nike-input w-full">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap space-y-2 lg:space-y-0 lg:space-x-2">
                                        <select name="role" class="nike-input inline-block w-32 py-2">
                                            <option value="admin" selected>Admin</option>
                                            <option value="client">Client</option>
                                        </select>
                                        
                                        <button type="submit" class="nike-btn-outline px-4 py-2 text-sm">Save</button>
                                </form>
                                        <form action="{{ route('superadmin.admins.destroy', $admin) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this admin account immediately?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nike-btn-danger px-4 py-2 text-sm">Remove</button>
                                        </form>
                                    </td>
                            </tr>
                            @endforeach
                            @if(count($admins) === 0)
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center font-bold text-gray-500 uppercase">No Admin Accounts found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
