<x-app-layout>
    <x-slot name="header">
        <h2 class="nike-heading text-2xl text-red-600">
            {{ __('Security Monitor') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="nike-card border-t-8 border-red-600">
                <h3 class="text-2xl font-black uppercase tracking-tight mb-8">System Audit Trail</h3>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left bg-white border-2 border-black">
                        <thead class="bg-black text-white uppercase text-sm tracking-wider font-bold">
                            <tr>
                                <th class="py-4 px-6">Time</th>
                                <th class="py-4 px-6">User</th>
                                <th class="py-4 px-6">Method</th>
                                <th class="py-4 px-6">Action</th>
                                <th class="py-4 px-6">Endpoint</th>
                                <th class="py-4 px-6">IP Address</th>
                                <th class="py-4 px-6">Result</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800 text-sm font-medium">
                            @forelse($logs as $log)
                                <tr class="border-b-2 border-gray-100 hover:bg-red-50 transition duration-150">
                                    <td class="py-4 px-6 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                    <td class="py-4 px-6">
                                        @if($log->user)
                                            <span class="font-bold text-black">{{ $log->user->username }}</span> 
                                            <span class="text-xs text-gray-500 uppercase">[{{ $log->user->role }}]</span>
                                        @else
                                            <span class="text-gray-400 font-bold uppercase">Guest/Unknown</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-2 py-1 bg-gray-200 text-gray-800 rounded font-bold uppercase text-xs">{{ $log->method }}</span>
                                    </td>
                                    <td class="py-4 px-6 font-bold uppercase">{{ $log->action_summary ?: 'N/A' }}</td>
                                    <td class="py-4 px-6 truncate max-w-xs">{{ $log->url }}</td>
                                    <td class="py-4 px-6">
                                        <div class="ip-tracker text-blue-600 font-bold text-xs" data-ip="{{ $log->ip_address }}">
                                            <span class="animate-pulse">Locating...</span><br>
                                            <span class="text-gray-400 font-mono">{{ $log->ip_address }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($log->status_code >= 200 && $log->status_code < 400)
                                            <span class="text-green-600 font-black uppercase text-xs tracking-wider">Pass [{{ $log->status_code }}]</span>
                                        @elseif($log->status_code === 422)
                                            <span class="text-yellow-600 font-black uppercase text-xs tracking-wider">Invalid [{{ $log->status_code }}]</span>
                                        @else
                                            <span class="text-red-600 font-black uppercase text-xs tracking-wider">Block [{{ $log->status_code }}]</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-400 font-bold uppercase text-lg">No audit logs found.</td>
                                </tr>
                            @endforelse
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
</x-app-layout>
