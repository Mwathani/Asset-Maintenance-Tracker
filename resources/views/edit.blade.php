<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modify Asset Record') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-sm" role="alert">
                    <p class="font-bold text-sm">Update Blocked: Please resolve the following errors:</p>
                    <ul class="mt-2 list-disc list-inside text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200 p-8">
                <div class="border-b pb-4 mb-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-black text-gray-900 tracking-tight">Update Device Details</h3>
                            <p class="text-xs text-gray-500 mt-1">Modifying properties for asset tracking reference code.</p>
                        </div>
                        <span class="inline-block bg-gray-100 text-gray-800 text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">
                            {{ $device->type }}
                        </span>
                    </div>
                </div>
                
                <form action="{{ route('devices.update', $device) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="type" value="{{ $device->type }}">

                    <div class="mb-5">
                        <label for="serial_number" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">
                            Serial Number
                        </label>
                        <input 
                            type="text" 
                            name="serial_number" 
                            id="serial_number"
                            value="{{ old('serial_number', $device->serial_number) }}"
                            placeholder="e.g. GOK-2026-DLP-12345" 
                            required
                            x-data
                            @input="$el.value = $el.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '')"
                            class="w-full font-mono text-sm border @error('serial_number') border-red-500 ring-1 ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror p-2.5 rounded-md outline-none transition uppercase shadow-sm" 
                        >
                        @error('serial_number')
                            <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                        @else
                            <p class="mt-1 text-[11px] text-gray-400">Unique physical asset identification index mark tag.</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">
                            Operational Lifecycle Status
                        </label>
                        <select 
                            name="status" 
                            id="status"
                            required
                            class="w-full text-sm border border-gray-300 p-2.5 rounded-md focus:border-blue-500 focus:ring-blue-500 outline-none bg-white shadow-sm"
                        >
                            <option value="functional" {{ old('status', $device->status) === 'functional' ? 'selected' : '' }}>FUNCTIONAL (In Active Use)</option>
                            <option value="faulty" {{ old('status', $device->status) === 'faulty' ? 'selected' : '' }}>FAULTY (Requires Maintenance/Repair)</option>
                            <option value="missing" {{ old('status', $device->status) === 'missing' ? 'selected' : '' }}>MISSING / STOLEN (Loss Logged)</option>
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    @if(auth()->user()->is_subcounty_admin || is_null(auth()->user()->school_id))
                        <div class="mb-5 p-4 bg-blue-50 rounded-lg border border-blue-100">
                            <label for="school_id" class="block text-xs font-bold uppercase tracking-wider text-blue-800 mb-1">
                                Institutional Custody Transfer
                            </label>
                            <select 
                                name="school_id" 
                                id="school_id"
                                required 
                                class="w-full text-sm border @error('school_id') border-red-500 @else border-blue-200 focus:border-blue-500 focus:ring-blue-500 @enderror p-2.5 rounded-md outline-none bg-white shadow-sm"
                            >
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" {{ old('school_id', $device->school_id) == $school->id ? 'selected' : '' }}>
                                        {{ $school->name }} ({{ strtoupper($school->level) }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[10px] text-blue-600 mt-1.5 uppercase tracking-widest font-black">Authorized: Sub-County Administrator Transfer Logic Active</p>
                            @error('school_id')
                                <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" name="school_id" value="{{ old('school_id', $device->school_id) }}">
                    @endif

                    <div class="mb-8">
                        <label for="assigned_to" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">
                            Assigned Location (Classroom / Storage Point Context)
                        </label>
                        <input 
                            type="text" 
                            name="assigned_to" 
                            id="assigned_to"
                            value="{{ old('assigned_to', $device->assigned_to) }}"
                            placeholder="e.g. Grade 3 West room, Digital Repository Cabinet" 
                            required
                            class="w-full text-sm border @error('assigned_to') border-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror p-2.5 rounded-md outline-none transition shadow-sm" 
                        >
                        @error('assigned_to')
                            <p class="mt-1.5 text-xs text-red-600 font-bold tracking-tight">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-6">
                        <a href="{{ route('dashboard') }}" class="text-sm font-bold text-gray-500 hover:text-gray-800 transition-colors duration-150">
                            Cancel Changes
                        </a>
                        <button 
                            type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-black text-xs uppercase tracking-wider px-6 py-3 rounded-lg shadow-md hover:shadow-lg transform active:scale-95 transition-all duration-150"
                        >
                            Apply Record Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>