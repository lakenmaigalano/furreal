
<div class="space-y-5">

    <div>
        <label class="block text-sm font-semibold text-[#355B43] mb-2">
            Shelter Name
        </label>

        <input type="text" name="name"
            value="{{ old('name', $shelter->name ?? '') }}"
            class="w-full rounded-xl border border-gray-200 p-3" required>

        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-[#355B43] mb-2">
            Address
        </label>

        <textarea name="address" rows="3"
            class="w-full rounded-xl border border-gray-200 p-3" required>{{ old('address', $shelter->address ?? '') }}</textarea>

        @error('address')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-[#355B43] mb-2">
            Contact Number
        </label>

        <input type="text" name="contact_number"
            value="{{ old('contact_number', $shelter->contact_number ?? '') }}"
            class="w-full rounded-xl border border-gray-200 p-3" required>

        @error('contact_number')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="flex flex-wrap gap-3 mt-6">

    <button type="submit"
        class="bg-[#477257] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#355B43]">
        {{ $buttonText ?? 'Save Shelter' }}
    </button>

    <button type="reset"
        class="bg-red-100 text-red-700 px-6 py-3 rounded-xl font-semibold hover:bg-red-200">
        Clear Form
    </button>

    <a href="{{ route('admin.shelters.index') }}"
        class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold">
        Cancel
    </a>

</div>

