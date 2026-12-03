@extends('layouts.app')

@section('title', 'Admin Dashboard | FurReal')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-12">

    <!-- Dashboard Heading -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-5 mb-10">

        <div>
            <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                FURREAL ADMINISTRATION
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-3">
                Admin Dashboard
            </h1>

            <p class="text-gray-500 mt-2">
                Welcome back! Here's what's happening at FurReal.
            </p>

            <p class="text-sm text-gray-500 mt-3">
                Database Queries:
                <span class="font-bold text-[#477257]">
                    {{ $queryCount }}
                </span>
            </p>
        </div>

        <span class="inline-flex items-center bg-[#E8F2E9] text-[#477257] px-6 py-3 rounded-full text-sm font-bold">
            Administrator
        </span>

    </div>


    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        <!-- Total Pets -->
        <div class="bg-white rounded-3xl p-7 shadow-sm border border-[#E7EFE8]">

            <p class="text-sm font-semibold text-gray-500">
                Total Pets
            </p>

            <h2 class="text-4xl font-extrabold text-[#315C49] mt-4">
                {{ $totalPets }}
            </h2>

            <p class="text-sm text-[#88A994] mt-3">
                Registered pets
            </p>

        </div>


        <!-- Available Pets -->
        <div class="bg-white rounded-3xl p-7 shadow-sm border border-[#E7EFE8]">

            <p class="text-sm font-semibold text-gray-500">
                Available Pets
            </p>

            <h2 class="text-4xl font-extrabold text-[#477257] mt-4">
                {{ $availablePets }}
            </h2>

            <p class="text-sm text-[#88A994] mt-3">
                Looking for a home
            </p>

        </div>


        <!-- Total Shelters -->
        <div class="bg-white rounded-3xl p-7 shadow-sm border border-[#E7EFE8]">

            <p class="text-sm font-semibold text-gray-500">
                Total Shelters
            </p>

            <h2 class="text-4xl font-extrabold text-[#594477] mt-4">
                {{ $totalShelters }}
            </h2>

            <p class="text-sm text-[#88A994] mt-3">
                Registered shelters
            </p>

        </div>


        <!-- Registered Adopters -->
        <div class="bg-white rounded-3xl p-7 shadow-sm border border-[#E7EFE8]">

            <p class="text-sm font-semibold text-gray-500">
                Registered Adopters
            </p>

            <h2 class="text-4xl font-extrabold text-[#65518B] mt-4">
                {{ $totalAdopters }}
            </h2>

            <p class="text-sm text-[#88A994] mt-3">
                Adopter profiles
            </p>

        </div>

    </div>


    <!-- Recent Pet Listings -->
    <div class="bg-white rounded-3xl shadow-sm border border-[#E7EFE8] overflow-hidden mb-10">

        <!-- Section Heading -->
        <div class="p-6 md:p-8 border-b border-[#EDF1ED]">

            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                PET DIRECTORY
            </p>

            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-5 mt-3">

                <div>
                    <h2 class="text-2xl font-extrabold text-[#315C49]">
                        Recent Pet Listings
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        View and manage your registered pets.
                    </p>
                </div>


                <!-- Management Buttons -->
                <div class="flex flex-wrap items-center gap-3">

                    <a href="{{ route('admin.pets.create') }}"
                       class="bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-5 py-3 rounded-full text-sm font-bold transition">
                        + Add Pet
                    </a>

                    <a href="{{ route('admin.pets.index') }}"
                       class="bg-[#E8E0F5] hover:bg-[#D8CBEF] text-[#594477] px-5 py-3 rounded-full text-sm font-bold transition">
                        Manage All Pets
                    </a>

                    <a href="{{ route('admin.adoptions.index') }}"
                       class="bg-[#DDF1E5] hover:bg-[#C9E6D5] text-[#365B48] px-5 py-3 rounded-full text-sm font-bold transition">
                        Manage Applications
                    </a>

                    <a href="{{ route('admin.shelters.index') }}"
                       class="bg-[#E8F2E9] hover:bg-[#D7E9DA] text-[#477257] px-5 py-3 rounded-full text-sm font-bold transition">
                        Manage Shelters
                    </a>

                </div>

            </div>

        </div>


        <!-- Pets Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-[#F0F7F1] text-[#496B59] text-xs uppercase tracking-wide">

                    <tr>
                        <th class="px-6 py-5">Pet Name</th>
                        <th class="px-6 py-5">Species</th>
                        <th class="px-6 py-5">Breed</th>
                        <th class="px-6 py-5">Shelter</th>
                        <th class="px-6 py-5">Status</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse ($recentPets as $pet)

                        <tr class="border-b border-[#EDF1ED] hover:bg-[#FAFCFA] transition">

                            <td class="px-6 py-5 font-bold text-[#315C49]">
                                {{ $pet->name }}
                            </td>

                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $pet->species }}
                            </td>

                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $pet->breed ?? 'Mixed Breed' }}
                            </td>

                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $pet->shelter?->name ?? 'No shelter assigned' }}
                            </td>

                            <td class="px-6 py-5">

                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-bold
                                    {{ $pet->status == 'Available'
                                        ? 'bg-green-100 text-green-700'
                                        : ($pet->status == 'Pending'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-purple-100 text-purple-700') }}">

                                    {{ $pet->status }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">

                                <div class="text-5xl mb-4">🐾</div>

                                <h3 class="text-lg font-bold text-[#315C49]">
                                    No Pets Found
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    No pets have been added yet.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- Recent Adoption Applications -->
    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-[#E7EFE8]">

        <!-- Section Heading -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">

            <div>
                <p class="text-xs font-bold tracking-widest text-[#88A994]">
                    APPLICATION MANAGEMENT
                </p>

                <h2 class="text-2xl font-extrabold text-[#315C49] mt-2">
                    Recent Adoption Applications
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    Keep track of people applying to adopt your pets.
                </p>
            </div>

            <a href="{{ route('admin.adoptions.index') }}"
               class="inline-flex items-center text-sm font-bold text-[#65518B] hover:underline">
                View All Applications →
            </a>

        </div>


        <!-- Applications List -->
        <div class="divide-y divide-[#EDF1ED]">

            @forelse ($recentApplications as $adopter)

                @foreach ($adopter->pets as $pet)

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 py-6">

                        <!-- Applicant Information -->
                        <div>

                            <p class="font-bold text-[#315C49]">
                                {{ $adopter->user->name }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                Applied for
                                <span class="font-semibold text-[#477257]">
                                    {{ $pet->name }}
                                </span>
                            </p>

                            <p class="text-xs text-gray-400 mt-2">
                                {{ $adopter->user->email }}
                            </p>

                        </div>


                        <!-- Application Status -->
                        <div>

                            <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold
                                {{ $pet->pivot->status == 'Approved'
                                    ? 'bg-[#DDF1E5] text-[#365B48]'
                                    : ($pet->pivot->status == 'Rejected'
                                        ? 'bg-[#F8DEDE] text-[#984747]'
                                        : 'bg-[#F5EED5] text-[#94752D]') }}">

                                {{ $pet->pivot->status }}

                            </span>

                        </div>

                    </div>

                @endforeach

            @empty

                <div class="py-12 text-center">

                    <div class="text-5xl mb-4">📋</div>

                    <h3 class="text-lg font-bold text-[#315C49]">
                        No Adoption Applications Yet
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        New applications will appear here.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection