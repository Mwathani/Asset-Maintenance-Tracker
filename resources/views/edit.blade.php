<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Device</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded shadow-lg">
        <h2 class="text-2xl font-bold mb-5 text-blue-900">Update Device Details</h2>
        
        <form action="/devices/{{ $device->id }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Serial Number</label>
                <input type="text" name="serial_number" value="{{ $device->serial_number }}" class="w-full border p-2 rounded bg-gray-50" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Status</label>
                <select name="status" class="w-full border p-2 rounded">
                    <option value="functional" {{ $device->status == 'functional' ? 'selected' : '' }}>Functional</option>
                    <option value="damaged" {{ $device->status == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="missing" {{ $device->status == 'missing' ? 'selected' : '' }}>Missing</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Location</label>
                <input type="text" name="assigned_to" value="{{ $device->assigned_to }}" class="w-full border p-2 rounded" required>
            </div>

            <input type="hidden" name="type" value="{{ $device->type }}">

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Update Device</button>
                <a href="/dashboard" class="text-gray-500 hover:underline">Back to Dashboard</a>
            </div>
        </form>
    </div>
</body>
</html>