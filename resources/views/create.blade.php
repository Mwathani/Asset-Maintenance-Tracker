<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('DLP Asset Provisioning') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-sm" role="alert">
                    <p class="font-bold text-sm">Please correct the following structural errors:</p>
                    <ul class="mt-2 list-disc list-inside text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200 p-8">
                <div class="border-b pb-4 mb-6">
                    <h3 class="text-lg font-black text-gray-900 tracking-tight">Register New DLP Device</h3>
                    <p class="text-xs text-gray-500 mt-1">Ensure device tags exactly match physical asset identification markings before submission.</p>
                </div>
                
                <form action="{{ route('devices.store') }}" method="POST">
                    @csrf 

                    <div class="mb-5">
                        <label for="serial_number" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">
                            Serial Number
                        </label>
                        <input 
                            type="text" 
                            name="serial_number" 
                            id="serial_number"
                            value="{{ old('serial_number') }}"
                            placeholder="e.g. GOK-2026-DLP-12345" 
                            required
                            x-data
                            @input="$el.value = $el.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '')"
                            class="w-full font-mono text-sm border @error('serial_number') border-red-500 ring-1 ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror p-2.5 rounded-md outline-none transition uppercase shadow-sm" 
                        >
                        @error('serial_number')
                            <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                        @else
                            <p class="mt-1 text-[11px] text-gray-400">Accepts only uppercase letters, numbers, and hyphens.</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="type" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">
                            Device Type
                        </label>
                        <select 
                            name="type" 
                            id="type"
                            required
                            class="w-full text-sm border border-gray-300 p-2.5 rounded-md focus:border-blue-500 focus:ring-blue-500 outline-none bg-white shadow-sm"
                        >
                            <option value="" disabled {{ old('type') ? '' : 'selected' }}>-- Choose Hardware Type --</option>
                            <option value="Learner Tablet" {{ old('type') === 'Learner Tablet' ? 'selected' : '' }}>Learner Tablet</option>
                            <option value="Teacher Laptop" {{ old('type') === 'Teacher Laptop' ? 'selected' : '' }}>Teacher Laptop</option>
                            <option value="Desktop Computer" {{ old('type') === 'Desktop Computer' ? 'selected' : '' }}>Desktop Computer</option>
                            <option value="Projector" {{ old('type') === 'Projector' ? 'selected' : '' }}>Projector</option>
                        </select>
                        @error('type')
                            <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    @if(auth()->user()->is_subcounty_admin || is_null(auth()->user()->school_id))
                        <div class="mb-5 p-4 bg-blue-50 rounded-lg border border-blue-100">
                            <label for="school_id" class="block text-xs font-bold uppercase tracking-wider text-blue-800 mb-1">
                                Target School Assignment
                            </label>
                            <select 
                                name="school_id" 
                                id="school_id"
                                required 
                                class="w-full text-sm border @error('school_id') border-red-500 @else border-blue-200 focus:border-blue-500 focus:ring-blue-500 @enderror p-2.5 rounded-md outline-none bg-white shadow-sm"
                            >
                                <option value="" disabled {{ old('school_id') ? '' : 'selected' }}>-- Select Receiving Institution --</option>
                                
                                @forelse($schools as $school)
                                    <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                        {{ $school->name }} ({{ strtoupper($school->level) }})
                                    </option>
                                @empty
                                    <option value="" disabled>No institutions populated. Seed database records first.</option>
                                @endforelse
                            </select>
                            <p class="text-[10px] text-blue-600 mt-1.5 uppercase tracking-widest font-black">Authorized: Sub-County Administrator Elevation Active</p>
                            @error('school_id')
                                <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" name="school_id" value="{{ auth()->user()->school_id }}">
                    @endif

                    <div class="mb-8">
                        <label for="assigned_to" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">
                            Assigned Location (Classroom/Room Number)
                        </label>
                        <input 
                            type="text" 
                            name="assigned_to" 
                            id="assigned_to"
                            value="{{ old('assigned_to') }}"
                            placeholder="e.g. Grade 1 North, CBC Storage Room, Computer Lab" 
                            required
                            class="w-full text-sm border @error('assigned_to') border-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror p-2.5 rounded-md outline-none transition shadow-sm" 
                        >
                        @error('assigned_to')
                            <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-6">
                        <a href="{{ route('dashboard') }}" class="text-sm font-bold text-gray-500 hover:text-gray-800 transition-colors duration-150">
                            &larr; Return to Dashboard
                        </a>
                        <button 
                            type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-black text-xs uppercase tracking-wider px-6 py-3 rounded-lg shadow-md hover:shadow-lg transform active:scale-95 transition-all duration-150"
                        >
                            Commit Asset Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>