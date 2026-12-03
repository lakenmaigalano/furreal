```php
@extends('layouts.app')

@section('title', 'FurReal - Find Your Forever Friend')

@section('content')

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 pt-10 pb-16">

        <div class="bg-[#DFEDE1] rounded-[2rem] overflow-hidden grid grid-cols-1 md:grid-cols-2 items-center">

            <!-- Hero Text -->
            <div class="p-8 md:p-14 lg:p-16">

                <span class="inline-block bg-white text-[#477257] px-4 py-2 rounded-full text-xs font-bold tracking-wide shadow-sm">
                    A HOME FOR EVERY PAW
                </span>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mt-7 text-[#315C49]">
                    Your new best friend is
                    <span class="text-[#91B69A]">waiting.</span>
                </h1>

                <p class="mt-6 text-[#64776B] leading-relaxed text-base md:text-lg max-w-lg">
                    Some friendships are meant to be found. Meet adorable pets looking for a loving family and a place to call home.
                </p>

                <div class="flex flex-wrap items-center gap-4 mt-8">

                    <a href="{{ route('pets.index') }}"
                       class="inline-block bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-8 py-4 rounded-full font-bold shadow-sm hover:shadow-md transition">
                        Meet Our Pets →
                    </a>

                    <a href="{{ route('about-us') }}"
                       class="text-[#477257] font-bold hover:text-[#315C49] transition">
                        Learn About Us
                    </a>

                </div>

                <div class="flex items-center gap-6 mt-12 pt-7 border-t border-[#C8DCCB]">

                    <div>
                        <p class="text-2xl font-extrabold text-[#315C49]">Love</p>
                        <p class="text-xs text-[#718477] mt-1">Without limits</p>
                    </div>

                    <div class="h-10 w-px bg-[#C8DCCB]"></div>

                    <div>
                        <p class="text-2xl font-extrabold text-[#315C49]">Care</p>
                        <p class="text-xs text-[#718477] mt-1">Every single day</p>
                    </div>

                    <div class="h-10 w-px bg-[#C8DCCB]"></div>

                    <div>
                        <p class="text-2xl font-extrabold text-[#315C49]">Home</p>
                        <p class="text-xs text-[#718477] mt-1">Forever and always</p>
                    </div>

                </div>
            </div>

            <!-- Hero Image -->
            <div class="h-[350px] md:h-full min-h-[450px] relative">

                <img
                    src="https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1200&q=85"
                    alt="Happy golden retriever waiting for a loving home"
                    class="w-full h-full object-cover"
                >

                <div class="absolute bottom-6 left-6 right-6 md:left-auto md:right-6 md:max-w-xs bg-white/95 backdrop-blur-sm rounded-2xl p-5 shadow-lg">

                    <p class="text-xs font-bold tracking-widest text-[#88A994]">
                        THE PERFECT COMPANION
                    </p>

                    <p class="text-lg font-extrabold text-[#315C49] mt-1">
                        Every paw deserves a home.
                    </p>

                </div>

            </div>

        </div>
    </section>


    <!-- Featured Pets -->
    <section class="max-w-7xl mx-auto px-6 py-12">

        <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-9">

            <div>
                <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                    MEET YOUR NEW BEST FRIEND
                </p>

                <h2 class="text-3xl md:text-4xl font-extrabold mt-3 text-[#315C49]">
                    Waiting for a family
                </h2>

                <p class="text-[#718477] mt-3">
                    These lovely companions are ready to find their forever homes.
                </p>
            </div>

            <a href="{{ route('pets.index') }}"
               class="text-[#477257] font-bold hover:text-[#315C49] transition">
                View all pets →
            </a>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @forelse ($pets as $pet)
                <x-pet-card :pet="$pet" />
            @empty

                <div class="col-span-full bg-white rounded-3xl p-12 text-center shadow-sm">

                    <p class="text-5xl mb-4">🐾</p>

                    <h3 class="text-xl font-bold text-[#315C49]">
                        No pets available right now
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Please check again soon. Your new best friend might be here next time!
                    </p>

                </div>

            @endforelse

        </div>

    </section>


    <!-- Why Adopt Section -->
    <section class="max-w-7xl mx-auto px-6 py-12">

        <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm grid grid-cols-1 md:grid-cols-2 items-center">

            <div class="h-72 md:h-full min-h-[350px]">

                <img
                    src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1000&q=85"
                    alt="Two happy dogs enjoying time together"
                    class="w-full h-full object-cover"
                >

            </div>

            <div class="p-8 md:p-14">

                <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                    WHY ADOPTION MATTERS
                </p>

                <h2 class="text-3xl md:text-4xl font-extrabold mt-4 text-[#315C49] leading-tight">
                    A little love changes everything.
                </h2>

                <p class="text-[#718477] mt-5 leading-relaxed">
                    Adoption gives animals another chance to experience a happy and loving life. Your decision can make a difference in the life of a pet waiting for a family.
                </p>

                <a href="{{ route('pets.index') }}"
                   class="inline-block mt-8 bg-[#315C49] hover:bg-[#254B3D] text-white px-8 py-4 rounded-full font-bold transition shadow-sm">
                    Find Your Companion →
                </a>

            </div>

        </div>

    </section>


    <!-- Final Call to Action -->
    <section class="max-w-7xl mx-auto px-6 pt-8 pb-16">

        <div class="bg-[#DFEDE1] rounded-[2rem] p-10 md:p-14 text-center">

            <p class="text-4xl mb-4">🐾</p>

            <h2 class="text-3xl md:text-4xl font-extrabold text-[#315C49]">
                Your forever friend is out there.
            </h2>

            <p class="text-[#718477] mt-4 max-w-xl mx-auto leading-relaxed">
                Take the first step toward a beautiful friendship. Browse our available pets and find the one who belongs in your home.
            </p>

            <a href="{{ route('pets.index') }}"
               class="inline-block mt-8 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-9 py-4 rounded-full font-bold shadow-sm transition">
                Start Your Adoption →
            </a>

        </div>

    </section>

@endsection
