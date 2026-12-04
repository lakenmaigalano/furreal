<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label for="name" class="block text-sm font-semibold text-[#355B43] mb-2">Pet Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $pet->name ?? '') }}"
            class="w-full rounded-xl border border-gray-200 p-3 @error('name') border-red-400 @enderror" required>
        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="species" class="block text-sm font-semibold text-[#355B43] mb-2">Species</label>
        <select id="species" name="species" class="w-full rounded-xl border border-gray-200 p-3" required>
            <option value="">Select species</option>
            @foreach (['Dog', 'Cat'] as $species)
                <option value="{{ $species }}" @selected(old('species', $pet->species ?? '') == $species)>
                    {{ $species }}
                </option>
            @endforeach
        </select>
        @error('species')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="breed" class="block text-sm font-semibold text-[#355B43] mb-2">Breed</label>
        <input type="text" id="breed" name="breed" value="{{ old('breed', $pet->breed ?? '') }}"
            class="w-full rounded-xl border border-gray-200 p-3">
        @error('breed')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="age" class="block text-sm font-semibold text-[#355B43] mb-2">Age</label>
        <input type="number" id="age" name="age" min="0" max="100"
            value="{{ old('age', $pet->age ?? '') }}"
            class="w-full rounded-xl border border-gray-200 p-3">
        @error('age')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="gender" class="block text-sm font-semibold text-[#355B43] mb-2">Gender</label>
        <select id="gender" name="gender" class="w-full rounded-xl border border-gray-200 p-3" required>
            <option value="">Select gender</option>
            @foreach (['Male', 'Female', 'Unknown'] as $gender)
                <option value="{{ $gender }}" @selected(old('gender', $pet->gender ?? '') == $gender)>
                    {{ $gender }}
                </option>
            @endforeach
        </select>
        @error('gender')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="shelter_id" class="block text-sm font-semibold text-[#355B43] mb-2">Shelter</label>
        <select id="shelter_id" name="shelter_id" class="w-full rounded-xl border border-gray-200 p-3" required>
            <option value="">Select shelter</option>
            @foreach ($shelters as $shelter)
                <option value="{{ $shelter->id }}"
                    @selected(old('shelter_id', $pet->shelter_id ?? '') == $shelter->id)>
                    {{ $shelter->name }}
                </option>
            @endforeach
        </select>
        @error('shelter_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Only admins choose the status --}}
    @can('access-admin')
        <div>
            <label for="status" class="block text-sm font-semibold text-[#355B43] mb-2">Status</label>
            <select id="status" name="status" class="w-full rounded-xl border border-gray-200 p-3" required>
                @foreach (['Available', 'Pending', 'Adopted'] as $status)
                    <option value="{{ $status }}"
                        @selected(old('status', $pet->status ?? 'Available') == $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
    @endcan

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-semibold text-[#355B43] mb-2">Description</label>
        <textarea id="description" name="description" rows="4"
            class="w-full rounded-xl border border-gray-200 p-3">{{ old('description', $pet->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="flex flex-wrap gap-3 mt-6">

    <button type="submit"
        class="bg-[#477257] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#355B43]">
        {{ $buttonText ?? 'Add Pet' }}
    </button>

    <button type="reset"
        class="bg-red-100 text-red-700 px-6 py-3 rounded-xl font-semibold hover:bg-red-200">
        Clear Form
    </button>

    <a href="{{ $cancelUrl ?? route('pets.index') }}"
        class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold">
        Cancel
    </a>

</div>