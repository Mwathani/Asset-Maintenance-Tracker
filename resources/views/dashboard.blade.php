<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('DLP School Asset Dashboard') }}
            </h2>
            <a href="/devices/create" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-md transition duration-200">
                + Register New Device
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm" role="alert">
                    <p class="font-bold">Success!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr class="bg-blue-800 text-white text-left text-xs uppercase font-bold tracking-wider">
                                <th class="px-6 py-4">Serial Number</th>
                                <th class="px-6 py-4">Device Type</th>
                                <th class="px-6 py-4">Assigned Location</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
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
                                            <a href="/devices/{{ $device->id }}/edit" class="text-blue-600 hover:text-blue-900">
                                                Edit
                                            </a>

                                            <form action="/devices/{{ $device->id }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this device from the system?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                                        No devices found in the system. Click "Register New Device" to add your first asset.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <p class="text-blue-800 text-sm font-semibold uppercase">Total Assets</p>
                    <p class="text-2xl font-bold">{{ $devices->count() }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border border-green-100">
                    <p class="text-green-800 text-sm font-semibold uppercase">Functional</p>
                    <p class="text-2xl font-bold">{{ $devices->where('status', 'functional')->count() }}</p>
                </div>
                <div class="bg-red-50 p-4 rounded-lg border border-red-100">
                    <p class="text-red-800 text-sm font-semibold uppercase">Damaged/Missing</p>
                    <p class="text-2xl font-bold">{{ $devices->where('status', '!=', 'functional')->count() }}</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>