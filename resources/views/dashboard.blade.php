<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DLP Asset Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-blue-800 mb-6">DLP School Asset Dashboard</h1>
        
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-blue-600 text-white text-left text-sm uppercase font-semibold">
                        <th class="px-5 py-3">Serial Number</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Location</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @foreach($devices as $device)
                    <tr class="border-b">
                        <td class="px-5 py-4">{{ $device->serial_number }}</td>
                        <td class="px-5 py-4">{{ $device->type }}</td>
                        <td class="px-5 py-4">{{ $device->assigned_to }}</td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-1 rounded text-xs {{ $device->status == 'functional' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                {{ strtoupper($device->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>