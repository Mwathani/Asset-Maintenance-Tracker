<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('DLP School Asset Dashboard') }}
            </h2>
            <div class="flex items-center space-x-4">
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
                 })
         ">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm" role="alert">
                    <p class="font-bold">Success!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- 1. Search Bar Section -->
            <div class="mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                    <div class="flex-grow">
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ $search ?? '' }}"
                            placeholder="Search by Serial Number or Device Type..." 
                            class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm text-sm"
                        >
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md font-bold text-sm transition">
                            Search
                        </button>
                        @if(request('search'))
                            <a href="{{ route('dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md font-bold text-sm transition">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>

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
                                <th class="px-6 py-4 border-b">School / Location</th>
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
                                        <div class="font-bold text-gray-800">{{ $device->school->name ?? 'Unknown School' }}</div>
                                        <div class="text-xs text-gray-400">{{ $device->assigned_to }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <!-- 2. Status Badge with Toggle Form -->
                                        <form action="{{ route('devices.toggle-status', $device) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Click to change status" class="inline-block px-3 py-1 rounded-full text-xs font-bold transition transform hover:scale-105 {{ $device->status == 'functional' ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                                                {{ strtoupper($device->status) }}
                                            </button>
                                        </form>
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
                                        @if(request('search'))
                                            No devices match "{{ request('search') }}". <a href="{{ route('dashboard') }}" class="text-blue-500 underline">Clear search</a>
                                        @else
                                            No devices found. Click "Register New Device" to begin.
                                        @endif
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