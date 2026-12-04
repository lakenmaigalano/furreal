
@extends('layouts.app')

@section('title', 'Pet Care Tips | FurReal')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-12">

    <!-- Hero -->
    <div class="bg-[#DFEDE1] rounded-[2rem] p-10 md:p-16 text-center">
        <span class="text-6xl">🐾</span>

        <h1 class="text-4xl md:text-5xl font-extrabold text-[#315C49] mt-5">
            Caring for Your Best Friend
        </h1>

        <p class="text-gray-600 mt-4 max-w-2xl mx-auto leading-relaxed">
            Every pet deserves love, attention, and proper care.
            Learn how to keep your furry companion happy and healthy.
        </p>
    </div>

    <!-- Care Tips -->
    <div class="mt-14">
        <h2 class="text-3xl font-extrabold text-center">
            Essential Pet Care Tips
        </h2>

        <p class="text-gray-500 text-center mt-3">
            Simple ways to give your pet the care they deserve.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">

            <div class="bg-white rounded-3xl p-7 shadow-sm">
                <div class="text-5xl">🥗</div>
                <h3 class="text-xl font-bold mt-5">Proper Nutrition</h3>
                <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                    Provide balanced meals, clean drinking water,
                    and food appropriate for your pet's age and needs.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-sm">
                <div class="text-5xl">🧼</div>
                <h3 class="text-xl font-bold mt-5">Grooming</h3>
                <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                    Keep your pet clean through regular bathing,
                    brushing, nail trimming, and dental care.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-sm">
                <div class="text-5xl">🏥</div>
                <h3 class="text-xl font-bold mt-5">Health Checkups</h3>
                <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                    Visit a veterinarian regularly and keep
                    vaccinations and preventive treatments updated.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-sm">
                <div class="text-5xl">🎾</div>
                <h3 class="text-xl font-bold mt-5">Exercise and Play</h3>
                <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                    Give your pet enough physical activity,
                    playtime, and mental stimulation every day.
                </p>
            </div>

        </div>
    </div>

    <!-- Reminder -->
    <div class="bg-white rounded-3xl p-10 text-center mt-14">
        <span class="text-5xl">❤️</span>

        <h2 class="text-3xl font-extrabold mt-4">
            Love Is Part of Good Care
        </h2>

        <p class="text-gray-500 max-w-2xl mx-auto mt-3">
            Give your pet a safe environment, patience,
            attention, and plenty of affection. Responsible
            pet ownership is a lifelong commitment.
        </p>

        <a href="{{ route('pets.index') }}"
           class="inline-block mt-6 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-8 py-3 rounded-full font-bold">
            Meet Our Pets
        </a>
    </div>

</section>

@endsection

