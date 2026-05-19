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
                <a href="{{ route('devices.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-md transition duration-200">
                    + Register New Device
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    
                    <div class="max-h-[550px] overflow-y-auto overflow-x-auto relative rounded-lg border border-gray-100 custom-scrollbar shadow-inner">
                        <table class="min-w-full leading-normal border-collapse">
                            <thead>
                                <tr class="sticky top-0 z-10 bg-gray-50 text-gray-600 text-left text-xs uppercase font-bold tracking-wider shadow-sm">
                                    <th class="px-6 py-4 bg-gray-50 border-b border-gray-200">Serial Number</th>
                                    <th class="px-6 py-4 bg-gray-50 border-b border-gray-200">Device Type</th>
                                    <th class="px-6 py-4 bg-gray-50 border-b border-gray-200">Jurisdiction & Location</th>
                                    <th class="px-6 py-4 bg-gray-50 border-b border-gray-200 text-center">Status</th>
                                    <th class="px-6 py-4 bg-gray-50 border-b border-gray-200 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($devices as $device)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 font-mono font-bold text-sm text-gray-900 tracking-tight">
                                            {{ $device->serial_number }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600 font-medium">
                                            {{ $device->type }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <div class="font-black text-gray-900 text-sm tracking-tight">
                                                {{ $device->school->name ?? 'Unknown School' }}
                                            </div>
                                            
                                            <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black bg-blue-50 text-blue-700 uppercase border border-blue-100 tracking-wider">
                                                    {{ $device->school->sub_county ?? 'N/A Sub-County' }}
                                                </span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black bg-purple-50 text-purple-700 uppercase border border-purple-100 tracking-wider">
                                                    Zone: {{ $device->school->zone ?? 'N/A' }}
                                                </span>
                                            </div>

                                            <div class="text-xs text-gray-400 mt-1.5 font-medium flex items-center">
                                                <span class="mr-1 text-gray-500">📍</span> {{ $device->assigned_to }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('devices.toggle-status', $device) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Click to switch status instantly" class="inline-block px-3 py-1 rounded-full text-xs font-black tracking-wider transition transform hover:scale-105 shadow-sm {{ $device->status == 'functional' ? 'bg-green-100 text-green-700 hover:bg-green-200 border border-green-200' : 'bg-red-100 text-red-700 hover:bg-red-200 border border-red-200' }}">
                                                    {{ strtoupper($device->status) }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            <div class="flex justify-end items-center space-x-4">
                                                <a href="{{ route('devices.edit', $device) }}" class="text-blue-600 hover:text-blue-900 font-bold transition-colors">
                                                    Edit
                                                </a>

                                                <form action="{{ route('devices.destroy', $device) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently remove this device record?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold transition-colors">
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
                                                No tracking items match your query: "{{ request('search') }}". <a href="{{ route('dashboard') }}" class="text-blue-500 underline font-bold">Clear filters</a>
                                            @else
                                                No active inventory deployed. Click "Register New Device" to begin tracking.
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
    </div>
</x-app-layout>