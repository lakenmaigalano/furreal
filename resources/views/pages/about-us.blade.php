
@extends('layouts.app')

@section('title', 'About Us | FurReal')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-12">

    <!-- Hero -->
    <div class="bg-[#DFEDE1] rounded-[2rem] p-10 md:p-16 text-center">
        <span class="text-6xl">🐾</span>

        <h1 class="text-4xl md:text-5xl font-extrabold text-[#315C49] mt-5">
            About FurReal
        </h1>

        <p class="text-gray-600 mt-4 max-w-2xl mx-auto leading-relaxed">
            Find your forever friend. We believe every pet deserves
            a loving home and every adoption can change a life.
        </p>
    </div>

    <!-- Our Story -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center mt-14">

        <div class="bg-white rounded-3xl p-10 shadow-sm">
            <span class="text-5xl">🏡</span>
            <h2 class="text-3xl font-extrabold text-[#315C49] mt-5">
                Our Story
            </h2>

            <p class="text-gray-500 mt-4 leading-relaxed">
                FurReal is a pet adoption platform designed to help
                people discover pets looking for a forever home.
                It provides a simple way to browse available pets
                and submit adoption applications.
            </p>
        </div>

        <div class="bg-white rounded-3xl p-10 shadow-sm">
            <span class="text-5xl">❤️</span>
            <h2 class="text-3xl font-extrabold text-[#315C49] mt-5">
                Our Mission
            </h2>

            <p class="text-gray-500 mt-4 leading-relaxed">
                Our mission is to encourage responsible pet adoption
                by connecting potential adopters with available pets
                and providing an organized adoption application process.
            </p>
        </div>

    </div>

    <!-- What We Offer -->
    <div class="mt-16 text-center">
        <h2 class="text-3xl font-extrabold text-[#315C49]">
            What FurReal Offers
        </h2>

        <p class="text-gray-500 mt-3">
            Making the adoption journey simpler and more organized.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-10">

            <div class="bg-white rounded-3xl p-7 shadow-sm">
                <span class="text-5xl">🐶</span>
                <h3 class="font-bold text-xl mt-4">Browse Pets</h3>
                <p class="text-gray-500 text-sm mt-2">
                    Explore pets available for adoption.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-sm">
                <span class="text-5xl">📝</span>
                <h3 class="font-bold text-xl mt-4">Apply for Adoption</h3>
                <p class="text-gray-500 text-sm mt-2">
                    Submit an application for your chosen pet.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-sm">
                <span class="text-5xl">🐾</span>
                <h3 class="font-bold text-xl mt-4">Manage Applications</h3>
                <p class="text-gray-500 text-sm mt-2">
                    Adoption requests can be reviewed by administrators.
                </p>
            </div>

        </div>
    </div>

    <!-- CTA -->
    <div class="bg-[#315C49] text-white rounded-3xl p-10 text-center mt-16">
        <h2 class="text-3xl font-extrabold">
            Ready to Meet Your New Best Friend?
        </h2>

        <p class="text-green-100 mt-3">
            Start exploring our available pets today.
        </p>

        <a href="{{ route('pets.index') }}"
           class="inline-block mt-6 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-8 py-3 rounded-full font-bold">
            Explore Pets
        </a>
    </div>

</section>

@endsection

