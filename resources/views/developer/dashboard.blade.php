<x-app-layout>
    <x-slot name="header">
        <h2 class="nike-heading text-2xl">
            {{ __('Developer Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">
            
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 font-bold" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Manage Global Ads -->
            <div class="nike-card">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">Manage Ad Banner</h3>
                
                <form action="{{ route('developer.updateAd') }}" method="POST">
                    @csrf
                    <div>
                        <label for="ad_text" class="block text-sm font-bold text-gray-700 uppercase">Ad Text</label>
                        <input type="text" name="ad_text" id="ad_text" class="nike-input mt-2" required value="{{ old('ad_text', $adText->value ?? '') }}">
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="nike-btn-outline w-full md:w-auto">Update Global Ad</button>
                    </div>
                </form>
            </div>

            <!-- Security Monitor Link -->
            <div class="nike-card bg-red-50 border-l-8 border-red-600 flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-black text-red-900 uppercase">Security Monitor</h3>
                    <p class="text-sm font-bold text-red-700 uppercase">Audit Trail & Threat System</p>
                </div>
                <a href="{{ route('developer.audit') }}" class="nike-btn-danger">View Audit Logs &rarr;</a>
            </div>

            <!-- Total Users Table -->
            <div class="nike-card">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-6">System Accounts Overview</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left bg-white border-2 border-black">
                        <thead class="bg-black text-white uppercase text-sm tracking-wider font-bold">
                            <tr>
                                <th class="py-4 px-6">ID</th>
                                <th class="py-4 px-6">Username</th>
                                <th class="py-4 px-6">Role</th>
                                <th class="py-4 px-6">Contact & Location</th>
                                <th class="py-4 px-6">Latest IP Trace</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800 text-sm font-medium">
                            @foreach($users as $user)
                            <tr class="border-b-2 border-gray-100 hover:bg-gray-50 transition duration-150">
                                <td class="py-4 px-6">{{ $user->id }}</td>
                                <td class="py-4 px-6 font-bold text-black">{{ $user->username }}</td>
                                <td class="py-4 px-6 uppercase text-gray-500 font-black">{{ $user->role }}</td>
                                <td class="py-4 px-6">
                                    <div class="text-xs text-gray-400 uppercase font-bold">Phone: <span class="text-gray-800">{{ $user->phone_number }}</span></div>
                                    <div class="text-xs text-gray-400 uppercase font-bold">Addr: <span class="text-gray-800 truncate block max-w-xs">{{ $user->address }}</span></div>
                                </td>
                                <td class="py-4 px-6">
                                    @php
                                        $latestIp = $user->activityLogs()->latest()->first()?->ip_address;
                                    @endphp
                                    @if($latestIp)
                                        <div class="ip-tracker text-blue-600 font-bold text-xs" data-ip="{{ $latestIp }}">
                                            <span class="animate-pulse">Locating...</span><br>
                                            <span class="text-gray-400 font-mono">{{ $latestIp }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 uppercase text-xs font-bold">No Trace yet</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const ipElements = document.querySelectorAll('.ip-tracker');
        const uniqueIps = [...new Set(Array.from(ipElements).map(el => el.dataset.ip).filter(ip => ip && ip !== '127.0.0.1' && ip !== '::1'))];
        
        if(uniqueIps.length > 0) {
            fetch('http://ip-api.com/batch', {
                method: 'POST',
                body: JSON.stringify(uniqueIps)
            })
            .then(res => res.json())
            .then(data => {
                const locMap = {};
                data.forEach(item => {
                    if(item.status === 'success') {
                        locMap[item.query] = `${item.city}, ${item.country}`;
                    }
                });
                ipElements.forEach(el => {
                    const ip = el.dataset.ip;
                    if(ip === '127.0.0.1' || ip === '::1') {
                        el.innerHTML = '&#x1F4CD; Localhost (No external location)';
                    } else if(locMap[ip]) {
                        el.innerHTML = `&#x1F4CD; ${locMap[ip]}<br><span class="text-[10px] text-gray-400 font-mono tracking-tighter">${ip}</span>`;
                    } else {
                        el.innerHTML = `&#x1F4CD; Unknown Region<br><span class="text-[10px] text-gray-400 font-mono tracking-tighter">${ip}</span>`;
                    }
                });
            }).catch(err => {
                ipElements.forEach(el => el.innerHTML = `&#x1F4CD; Failed to locate<br><span class="text-[10px] text-gray-400 font-mono tracking-tighter">${el.dataset.ip}</span>`);
            });
        } else {
            ipElements.forEach(el => {
                if(el.dataset.ip === '127.0.0.1' || el.dataset.ip === '::1') {
                    el.innerHTML = '&#x1F4CD; Localhost (No external location)';
                }
            });
        }
    });
    </script>
            </div>

        </div>
    </div>
</x-app-layout>
