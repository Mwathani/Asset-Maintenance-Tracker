<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Device</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded shadow">
        <h2 class="text-2xl font-bold mb-5">Register New DLP Device</h2>
        <form action="/devices" method="POST">
            @csrf <div class="mb-4">
                <label class="block text-gray-700">Serial Number</label>
                <input type="text" name="serial_number" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Device Type</label>
                <select name="type" class="w-full border p-2 rounded">
                    <option value="Learner Tablet">Learner Tablet</option>
                    <option value="Teacher Laptop">Teacher Laptop</option>
                    <option value="Desktop Computer">Desktop Computer</option>
                    <option value="Projector">Projector</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Assigned To (Class/Room)</label>
                <input type="text" name="assigned_to" class="w-full border p-2 rounded" placeholder="e.g. Grade 8 North" required>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save Device</button>
            <a href="/dashboard" class="text-gray-500 ml-4">Cancel</a>
        </form>
    </div>
</body>
</html>