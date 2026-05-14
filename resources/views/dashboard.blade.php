<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('DLP School Asset Dashboard') }}
            </h2>
            <div class="flex items-center space-x-4">
                <!-- Real-time Status Indicator -->
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <span class="w-2 h-2 mr-2 bg-green-500 rounded-full animate-pulse"></span>
                    Live Sync Active
                </span>
                <a href="/devices/create" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-md transition duration-200">
                    + Register New Device
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Main Dashboard Container with Alpine.js Real-time Logic -->
    <div class="py-12" 
         x-data="{ 
            total: {{ $devices->count() }}, 
            functional: {{ $devices->where('status', 'functional')->count() }}, 
            damaged: {{ $devices->where('status', '!=', 'functional')->count() }} 
         }"
         x-init="
            window.Echo.channel('inventory')
                .listen('DeviceUpdated', (e) => {
                    total = e.total;
                    functional = e.functional;
                    damaged = e.damaged;
                    // Optional: Trigger a fresh data fetch for the table via Inertia or Alpine if needed
                    // For now, we update the counts instantly.
                 })
         ">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm" role="alert">
                    <p class="font-bold">Success!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Real-time Counter Cards -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-blue-100">
                    <p class="text-blue-600 text-xs font-bold uppercase tracking-wider">Total Assets</p>
                    <p class="text-3xl font-black text-gray-900" x-text="total"></p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-green-100">
                    <p class="text-green-600 text-xs font-bold uppercase tracking-wider">Functional</p>
                    <p class="text-3xl font-black text-gray-900" x-text="functional"></p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-red-100">
                    <p class="text-red-600 text-xs font-bold uppercase tracking-wider">Damaged/Missing</p>
                    <p class="text-3xl font-black text-gray-900" x-text="damaged"></p>
                </div>
            </div>

            <!-- Asset Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-left text-xs uppercase font-bold tracking-wider">
                                <th class="px-6 py-4 border-b">Serial Number</th>
                                <th class="px-6 py-4 border-b">Device Type</th>
                                <th class="px-6 py-4 border-b">Assigned Location</th>
                                <th class="px-6 py-4 border-b text-center">Status</th>
                                <th class="px-6 py-4 border-b text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($devices as $device)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $device->serial_number }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $device->type }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $device->assigned_to }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $device->status == 'functional' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ strtoupper($device->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium">
                                        <div class="flex justify-end items-center space-x-4">
                                            <a href="/devices/{{ $device->id }}/edit" class="text-blue-600 hover:text-blue-900 font-bold">
                                                Edit
                                            </a>

                                            <form action="/devices/{{ $device->id }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this device?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">
                                        No devices found. Click "Register New Device" to begin.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>