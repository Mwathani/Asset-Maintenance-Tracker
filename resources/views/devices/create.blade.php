<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('DLP Asset Provisioning') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="deviceFormHandler()">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            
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
                
                <form action="{{ route('devices.store') }}" method="POST" @submit.prevent="handleSubmit">
                    @csrf 

                    <input type="hidden" name="is_new_school" :value="isNewSchool.toString()">
f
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
                        <div class="mb-5 p-5 bg-slate-50 rounded-xl border border-gray-200 transition-all duration-300">
                            <div class="flex justify-between items-center mb-3">
                                <label class="block text-xs font-black uppercase tracking-wider text-gray-700">
                                    Institution Destination
                                </label>
                                <button type="button" @click="isNewSchool = !isNewSchool" class="text-[11px] bg-blue-600 hover:bg-blue-700 text-white font-black uppercase tracking-tight py-1 px-2.5 rounded shadow-sm transition">
                                    <span x-text="isNewSchool ? '← Select From Registered List' : '+ Register New School'"></span>
                                </button>
                            </div>

                            <div x-show="!isNewSchool" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" class="space-y-1">
                                <select 
                                    name="school_id" 
                                    id="school_id"
                                    :required="!isNewSchool"
                                    class="w-full text-sm border border-gray-300 p-2.5 rounded-md focus:border-blue-500 focus:ring-blue-500 bg-white shadow-sm"
                                >
                                    <option value="" disabled {{ old('school_id') ? '' : 'selected' }}>-- Select Receiving Institution --</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                            {{ $school->name }} ({{ $school->sub_county }} - {{ $school->zone }})
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-[10px] text-gray-400 italic">Select your assigned station if it already exists on the registry network.</p>
                            </div>

                            <div x-show="isNewSchool" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" class="space-y-4 border-t border-gray-200 pt-3 mt-2">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">New School Name</label>
                                        <input type="text" name="new_school_name" value="{{ old('new_school_name') }}" :required="isNewSchool" placeholder="e.g. Kenyatta Primary" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">MoE Institution Code</label>
                                        <input type="text" name="new_school_code" value="{{ old('new_school_code') }}" :required="isNewSchool" placeholder="e.g. 20260001" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">Sub-County</label>
                                        <input type="text" name="new_sub_county" value="{{ old('new_sub_county') }}" :required="isNewSchool" placeholder="e.g. Rarieda" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">Educational Zone</label>
                                        <input type="text" name="new_zone" value="{{ old('new_zone') }}" :required="isNewSchool" placeholder="e.g. Rarieda West" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">Electoral Ward</label>
                                        <input type="text" name="new_ward" value="{{ old('new_ward') }}" :required="isNewSchool" placeholder="e.g. South Rarieda" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                    </div>
                                </div>
                            </div>

                            <p class="text-[9px] text-blue-600 mt-3 uppercase tracking-widest font-black">Authorized: Sub-County Administrator Elevation Active</p>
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
                        <div class="flex flex-col items-end space-y-2">
                            <button 
                                type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white font-black text-xs uppercase tracking-wider px-6 py-3 rounded-lg shadow-md hover:shadow-lg transform active:scale-95 transition-all duration-150"
                            >
                                Commit Asset Record
                            </button>
                            <span x-text="statusMessage" :class="isOfflineMode ? 'text-amber-600' : 'text-green-600'" class="text-[10px] font-bold uppercase tracking-wider"></span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <script>
    function deviceFormHandler() {
        return {
            isNewSchool: {{ old('is_new_school', 'false') }},
            statusMessage: navigator.onLine ? 'Network State: Online' : 'Network State: Local Offline Storage Active',
            isOfflineMode: !navigator.onLine,
            
            init() {
                window.addEventListener('online', () => { 
                    this.statusMessage = 'Network State: Online'; 
                    this.isOfflineMode = false; 
                    this.syncPendingRecords(); 
                });
                window.addEventListener('offline', () => { 
                    this.statusMessage = 'Network State: Local Offline Storage Active'; 
                    this.isOfflineMode = true; 
                    this.isNewSchool = true; 
                });
            },

            async handleSubmit(e) {
                const formData = new FormData(e.target);
                const payload = Object.fromEntries(formData.entries());

                if (!navigator.onLine) {
                    await db.devices.add({
                        serial_number: payload.serial_number,
                        type: payload.type,
                        assigned_to: payload.assigned_to,
                        school_id: payload.school_id || null,
                        new_school_name: payload.new_school_name || null,
                        new_school_code: payload.new_school_code || null,
                        new_sub_county: payload.new_sub_county || null,
                        new_zone: payload.new_zone || null,
                        new_ward: payload.new_ward || null,
                        sync_status: 'pending'
                    });

                    alert('DLP Sync Notice: Network connectivity drop caught. Record safely logged to local hardware storage. Syncing will occur automatically.');
                    window.location.href = "{{ route('dashboard') }}";
                } else {
                    try {
                        const response = await fetch("{{ route('devices.store') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(payload)
                        });

                        if (response.ok) {
                            window.location.href = "{{ route('dashboard') }}";
                        } else if (response.status === 422) {
                            const data = await response.json();
                            alert('Validation Error: ' + Object.values(data.errors).flat().join('\n'));
                        } else {
                            alert('An unexpected server error occurred. Check your database connection or logs.');
                        }
                    } catch (error) {
                        console.error('Submission network error:', error);
                        alert('Network transmission failed. Please verify your connection to NeonDB.');
                    }
                }
            },

            async syncPendingRecords() {
                const pending = await db.devices.where({ sync_status: 'pending' }).toArray();
                if (pending.length === 0) return;

                console.log(`Connection heartbeat established. Dispatching ${pending.length} local inventory adjustments to the cloud database...`);

                for (const record of pending) {
                    try {
                        const response = await fetch("{{ route('devices.store') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(record)
                        });

                        if (response.ok) {
                            await db.devices.delete(record.local_id);
                        }
                    } catch (error) {
                        console.error('System synchronization pipeline bottleneck encountered: ', error);
                        break;
                    }
                }
            }
        }
    }
    </script>
</x-app-layout>