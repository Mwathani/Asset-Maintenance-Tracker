<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-4">Edit Device: {{ $device->serial_number }}</h2>

                <form action="{{ route('devices.update', $device) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block font-bold">Serial Number</label>
                        <input type="text" name="serial_number" value="{{ old('serial_number', $device->serial_number) }}" class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold">Type</label>
                        <input type="text" name="type" value="{{ old('type', $device->type) }}" class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold">School</label>
                        <select name="school_id" class="w-full border-gray-300 rounded">
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ $device->school_id == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold">Status</label>
                        <select name="status" class="w-full border-gray-300 rounded">
                            <option value="functional" {{ $device->status == 'functional' ? 'selected' : '' }}>Functional</option>
                            <option value="damaged" {{ $device->status == 'damaged' ? 'selected' : '' }}>Damaged</option>
                            <option value="missing" {{ $device->status == 'missing' ? 'selected' : '' }}>Missing</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Device</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>