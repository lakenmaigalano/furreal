
@extends('layouts.app')

@section('title', 'Adoption Application | FurReal')

@section('content')
<section class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('pets.show', $pet) }}"
            class="text-[#477257] hover:underline text-sm">
            ← Back to Pet Details
        </a>

        <h1 class="text-3xl font-bold text-[#355B43] mt-4">
            Adoption Application
        </h1>

        <p class="text-gray-500 mt-2">
            Complete your details to apply for {{ $pet->name }}.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8">

        <div class="bg-[#E8F2E9] rounded-xl p-4 mb-6">
            <p class="text-sm text-[#355B43]">Applying to adopt:</p>
            <h2 class="text-xl font-bold text-[#355B43]">
                {{ $pet->name }}
            </h2>
            <p class="text-sm text-gray-600">{{ $pet->species }} · {{ $pet->breed }}</p>
        </div>

        <form action="{{ route('adoptions.store', $pet) }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-semibold text-[#355B43] mb-2">
                    Full Name
                </label>

                <input type="text"
                    value="{{ auth()->user()->name }}"
                    class="w-full rounded-xl border border-gray-200 p-3 bg-gray-100"
                    disabled>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-[#355B43] mb-2">
                    Contact Number
                </label>

                <input type="text" name="phone"
                    value="{{ old('phone', auth()->user()->adopter->phone ?? '') }}"
                    placeholder="Enter your contact number"
                    class="w-full rounded-xl border border-gray-200 p-3"
                    required>

                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-[#355B43] mb-2">
                    Home Address
                </label>

                <textarea name="address" rows="3"
                    placeholder="Enter your complete address"
                    class="w-full rounded-xl border border-gray-200 p-3"
                    required>{{ old('address', auth()->user()->adopter->address ?? '') }}</textarea>

                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                    class="bg-[#477257] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#355B43]">
                    Submit Application
                </button>

                <a href="{{ route('pets.show', $pet) }}"
                    class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</section>
@endsection
