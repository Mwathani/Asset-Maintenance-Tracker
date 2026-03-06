<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DLP Asset Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto">
        
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-blue-900 tracking-tight">
                DLP School Asset Dashboard
            </h1>
            <a href="/devices/create" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1">
                + Register Device
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm" role="alert">
                <p class="font-bold">Success!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif
        
        <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-gray-200">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-blue-800 text-white text-left text-xs uppercase font-bold tracking-wider">
                        <th class="px-6 py-4">Serial Number</th>
                        <th class="px-6 py-4">Device Type</th>
                        <th class="px-6 py-4">Assigned Location</th>
                        <th class="px-6 py-4 text-center">Current Status</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-200">
                    @forelse($devices as $device)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $device->serial_number }}</td>
                        <td class="px-6 py-4">{{ $device->type }}</td>
                        <td class="px-6 py-4">{{ $device->assigned_to }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $device->status == 'functional' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ strtoupper($device->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 flex items-center space-x-4">
                            <a href="/devices/{{ $device->id }}/edit" class="text-blue-600 hover:text-blue-900 font-bold">Edit</a>

                            <form action="/devices/{{ $device->id }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this device?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">
                            No devices registered yet. Click "Register Device" to start.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <p class="mt-6 text-center text-gray-400 text-sm">
            &copy; 2026 DLP Intern Management System
        </p>
    </div>
</body>
</html>