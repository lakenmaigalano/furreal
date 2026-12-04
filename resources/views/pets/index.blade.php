@extends('layouts.app')

@section('title', 'Adopt a Pet | FurReal')

@section('content')

<!-- Page Banner -->
<section class="max-w-7xl mx-auto px-6 pt-10">

    <div class="relative rounded-[2rem] overflow-hidden min-h-[300px] md:min-h-[350px] flex items-center">

        <img
            src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=85"
            alt="Happy dogs spending time together"
            class="absolute inset-0 w-full h-full object-cover"
        >

        <div class="absolute inset-0 bg-[#254B3D]/65"></div>

        <div class="relative z-10 p-8 md:p-14 max-w-2xl">

            <span class="inline-block bg-white/20 text-white px-4 py-2 rounded-full text-xs font-bold tracking-widest">
                FIND YOUR FOREVER FRIEND
            </span>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight mt-6">
                A new friend is waiting for you.
            </h1>

            <p class="text-white/85 mt-5 leading-relaxed max-w-lg">
                Every pet has a story. Maybe you're the next beautiful chapter in theirs. Explore our adorable companions looking for a loving home.
            </p>

        </div>

    </div>

</section>


<!-- Search and Filter -->
<section class="max-w-7xl mx-auto px-6 mt-10">

    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-[#E7EFE8]">

        <div class="mb-6">

            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                FIND YOUR MATCH
            </p>

            <h2 class="text-2xl font-extrabold text-[#315C49] mt-2">
                Search our available pets
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Search by name or narrow down your choices by species.
            </p>

        </div>

        <form action="{{ route('pets.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>

                <label class="block text-sm font-semibold text-[#496B59] mb-2">
                    Pet Name
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="e.g. Mochi"
                    class="w-full bg-[#F8FAF8] border border-[#E3EDE5] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A8C5AE] transition"
                >

            </div>

            <div>

                <label class="block text-sm font-semibold text-[#496B59] mb-2">
                    Species
                </label>

                <select
                    name="species"
                    class="w-full bg-[#F8FAF8] border border-[#E3EDE5] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A8C5AE] transition"
                >
                    <option value="">All pets</option>

                    <option value="Dog" {{ request('species') == 'Dog' ? 'selected' : '' }}>
                        Dogs
                    </option>

                    <option value="Cat" {{ request('species') == 'Cat' ? 'selected' : '' }}>
                        Cats
                    </option>

                </select>

            </div>

            <div class="flex items-end gap-2">

                <button
                    type="submit"
                    class="flex-1 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] rounded-xl font-bold py-3 transition shadow-sm"
                >
                    Search Pets →
                </button>

                <a href="{{ route('pets.index') }}"
                   class="px-5 py-3 rounded-xl border border-[#E3EDE5] text-[#477257] font-semibold hover:bg-[#F0F7F1] transition">
                    Reset
                </a>

            </div>

        </form>

    </div>

</section>


<!-- Pet Results -->
<section class="max-w-7xl mx-auto px-6 py-14">

    <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-3 mb-8">

        <div>

            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                MEET YOUR COMPANION
            </p>

            <h2 class="text-3xl font-extrabold text-[#315C49] mt-2">
                Available Pets
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Take a look at the lovely pets waiting for a family.
            </p>

        </div>

        <div class="bg-[#E3EEE5] text-[#477257] px-5 py-3 rounded-full text-sm font-bold">
            {{ $pets->total() }} {{ $pets->total() == 1 ? 'pet' : 'pets' }} found
        </div>

    </div>


    <!-- Pet Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @forelse ($pets as $pet)

            <x-pet-card :pet="$pet" />

        @empty

            <div class="col-span-full bg-white rounded-3xl p-12 text-center shadow-sm border border-[#E7EFE8]">

                <span class="text-6xl">🐾</span>

                <h3 class="text-2xl font-extrabold text-[#315C49] mt-5">
                    No pets found
                </h3>

                <p class="text-gray-500 mt-3 max-w-md mx-auto">
                    We couldn't find any pets matching your search. Try changing your search term or selecting another species.
                </p>

                <a href="{{ route('pets.index') }}"
                   class="inline-block mt-6 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-7 py-3 rounded-full font-bold transition">
                    View All Pets
                </a>

            </div>

        @endforelse

    </div>


    <!-- Pagination -->
    <div class="mt-12">
        {{ $pets->links() }}
    </div>

    <p class="mt-4 text-center text-xs text-gray-400">Queries on this page: {{ $queryCount }}</p>

</section>

@endsection