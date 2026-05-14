<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Device | DLP Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 md:p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-blue-600">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Register New DLP Device</h2>
        
        <form action="/devices" method="POST">
            @csrf 

            <!-- Serial Number -->
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Serial Number</label>
                <input type="text" name="serial_number" 
                       class="w-full border border-gray-300 p-2.5 rounded-md focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition" 
                       placeholder="e.g. DLP-TAB-1234" required>
            </div>

            <!-- Device Type -->
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Device Type</label>
                <select name="type" class="w-full border border-gray-300 p-2.5 rounded-md focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none bg-white">
                    <option value="Learner Tablet">Learner Tablet</option>
                    <option value="Teacher Laptop">Teacher Laptop</option>
                    <option value="Desktop Computer">Desktop Computer</option>
                    <option value="Projector">Projector</option>
                </select>
            </div>

            <!-- School Selection -->
            {{-- We show this if you are an admin OR if you haven't assigned a school to your user yet --}}
            @if(auth()->user()->is_subcounty_admin || is_null(auth()->user()->school_id))
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Target School</label>
                <select name="school_id" required 
                        class="w-full border border-gray-300 p-2.5 rounded-md focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none bg-blue-50">
                    <option value="" disabled selected>-- Select School --</option>
                    @forelse(\App\Models\School::all() as $school)
                        <option value="{{ $school->id }}">{{ $school->name }} ({{ ucfirst($school->level) }})</option>
                    @empty
                        <option value="" disabled>No schools found. Please add a school first.</option>
                    @endforelse
                </select>
                <p class="text-[10px] text-blue-600 mt-1 uppercase tracking-wider font-semibold">Sub-County Admin Access</p>
            </div>
            @endif

            <!-- Assigned Location -->
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-1">Assigned To (Class/Room)</label>
                <input type="text" name="assigned_to" 
                       class="w-full border border-gray-300 p-2.5 rounded-md focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none" 
                       placeholder="e.g. Grade 1 North or CBC Store" required>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between border-t pt-6">
                <a href="/dashboard" class="text-gray-600 hover:text-gray-900 font-medium transition">
                    &larr; Back to Dashboard
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-2.5 rounded-md shadow-lg transform active:scale-95 transition">
                    Save Asset
                </button>
            </div>
        </form>
    </div>
</body>
</html>