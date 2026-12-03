@extends('layouts.app')

@section('title', 'Adoption Application | FurReal')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-12">

    <!-- Back Link -->
    <a href="{{ route('pets.show', $pet) }}"
       class="inline-flex items-center text-sm font-semibold text-[#477257] hover:text-[#315C49] transition">
        ← Back to Pet Details
    </a>


    <!-- Page Heading -->
    <div class="mt-6 mb-10">

        <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
            TAKE THE FIRST STEP
        </p>

        <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-3">
            Adoption Application
        </h1>

        <p class="text-gray-500 mt-3 max-w-xl">
            You're one step closer to welcoming a new family member. Complete the form below to apply.
        </p>

    </div>


    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-start">

        <!-- Pet Summary -->
        <div class="lg:col-span-2">

            <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm border border-[#E7EFE8]">

                <div class="h-64 bg-[#DFEDE1]">

                    <img
                        src="https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=900&q=85"
                        alt="{{ $pet->name }}"
                        class="w-full h-full object-cover"
                    >

                </div>

                <div class="p-7">

                    <p class="text-xs font-bold tracking-widest text-[#88A994]">
                        YOUR POTENTIAL NEW COMPANION
                    </p>

                    <h2 class="text-2xl font-extrabold text-[#315C49] mt-3">
                        {{ $pet->name }}
                    </h2>

                    <p class="text-[#88A994] font-semibold mt-1">
                        {{ $pet->breed ?? 'Mixed Breed' }}
                    </p>

                    <div class="flex flex-wrap gap-2 mt-5">

                        <span class="bg-[#E8F1E9] text-[#477257] text-xs font-bold px-4 py-2 rounded-full">
                            {{ $pet->species }}
                        </span>

                        <span class="bg-[#F0F7F1] text-[#477257] text-xs font-bold px-4 py-2 rounded-full">
                            {{ $pet->gender }}
                        </span>

                        <span class="bg-[#F0F7F1] text-[#477257] text-xs font-bold px-4 py-2 rounded-full">
                            @if ($pet->age !== null)
                                {{ $pet->age }} {{ $pet->age == 1 ? 'year old' : 'years old' }}
                            @else
                                Unknown age
                            @endif
                        </span>

                    </div>

                    <div class="border-t border-[#EDF1ED] mt-6 pt-5">

                        <p class="text-xs text-gray-400 uppercase font-bold tracking-wide">
                            Shelter
                        </p>

                        <p class="text-sm font-semibold text-[#496B59] mt-2">
                            {{ $pet->shelter?->name ?? 'No shelter assigned' }}
                        </p>

                    </div>

                </div>

            </div>


            <!-- Reminder -->
            <div class="bg-[#DFEDE1] rounded-2xl p-6 mt-5">

                <h3 class="font-extrabold text-[#315C49]">
                    A new beginning starts here.
                </h3>

                <p class="text-sm text-[#64776B] leading-relaxed mt-2">
                    Please provide accurate contact information so the adoption team can reach you regarding your application.
                </p>

            </div>

        </div>


        <!-- Application Form -->
        <div class="lg:col-span-3">

            <div class="bg-white rounded-[2rem] shadow-sm border border-[#E7EFE8] p-7 md:p-10">

                <div class="mb-8">

                    <h2 class="text-2xl font-extrabold text-[#315C49]">
                        Your Information
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        Fill in your details to submit your adoption request.
                    </p>

                </div>


                <form action="{{ route('adoptions.store', $pet) }}" method="POST">

                    @csrf


                    <!-- Full Name -->
                    <div class="mb-6">

                        <label class="block text-sm font-bold text-[#496B59] mb-2">
                            Full Name
                        </label>

                        <input
                            type="text"
                            value="{{ auth()->user()->name }}"
                            class="w-full rounded-xl border border-[#E3EDE5] p-4 bg-[#F8FAF8] text-gray-500 cursor-not-allowed"
                            disabled
                        >

                        <p class="text-xs text-gray-400 mt-2">
                            Your name is taken from your registered account.
                        </p>

                    </div>


                    <!-- Contact Number -->
                    <div class="mb-6">

                        <label class="block text-sm font-bold text-[#496B59] mb-2">
                            Contact Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone', auth()->user()->adopter?->phone ?? '') }}"
                            placeholder="e.g. 09123456789"
                            class="w-full rounded-xl border border-[#E3EDE5] p-4 focus:outline-none focus:ring-2 focus:ring-[#A8C5AE] transition"
                            required
                        >

                        @error('phone')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- Home Address -->
                    <div class="mb-8">

                        <label class="block text-sm font-bold text-[#496B59] mb-2">
                            Home Address
                        </label>

                        <textarea
                            name="address"
                            rows="4"
                            placeholder="Enter your complete home address"
                            class="w-full rounded-xl border border-[#E3EDE5] p-4 focus:outline-none focus:ring-2 focus:ring-[#A8C5AE] transition resize-none"
                            required>{{ old('address', auth()->user()->adopter?->address ?? '') }}</textarea>

                        @error('address')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3">

                        <button
                            type="submit"
                            class="flex-1 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] py-4 rounded-full font-extrabold transition shadow-sm"
                        >
                            Submit Application →
                        </button>

                        <a
                            href="{{ route('pets.show', $pet) }}"
                            class="text-center bg-[#F0F7F1] hover:bg-[#E3EEE5] text-[#477257] px-8 py-4 rounded-full font-bold transition"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection
