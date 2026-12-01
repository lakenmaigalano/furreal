
@extends('layouts.app')

@section('title', 'Admin Dashboard | FurReal')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-10">

    <!-- Dashboard Heading -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-10">

        <div>
            <p class="text-sm font-semibold text-[#88A994]">
                FURREAL MANAGEMENT
            </p>

            <h1 class="text-3xl font-extrabold mt-2">
                Admin Dashboard
            </h1>

            <p class="text-gray-500 mt-2">
                Welcome back! Here's what's happening at FurReal.
            </p>
        </div>

        <span class="bg-[#DFEDE1] text-[#315C49] px-5 py-3 rounded-full text-sm font-semibold">
            Administrator
        </span>

    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Total Pets -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-[#E5EFE7]">
            <p class="text-sm text-gray-500">Total Pets</p>
            <h2 class="text-4xl font-extrabold text-[#355B43] mt-3">
                {{ $totalPets }}
            </h2>
            <p class="text-sm text-[#88A994] mt-2">Registered pets</p>
        </div>

        <!-- Available Pets -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-[#E5EFE7]">
            <p class="text-sm text-gray-500">Available Pets</p>
            <h2 class="text-4xl font-extrabold text-[#477257] mt-3">
                {{ $availablePets }}
            </h2>
            <p class="text-sm text-[#88A994] mt-2">Looking for a home</p>
        </div>

        <!-- Total Shelters -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-[#E5EFE7]">
            <p class="text-sm text-gray-500">Total Shelters</p>
            <h2 class="text-4xl font-extrabold text-[#594477] mt-3">
                {{ $totalShelters }}
            </h2>
            <p class="text-sm text-[#88A994] mt-2">Registered shelters</p>
        </div>

        <!-- Registered Adopters -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-[#E5EFE7]">
            <p class="text-sm text-gray-500">Registered Adopters</p>
            <h2 class="text-4xl font-extrabold text-[#65518B] mt-3">
                {{ $totalAdopters }}
            </h2>
            <p class="text-sm text-[#88A994] mt-2">Adopter profiles</p>
        </div>

    </div>
    <br>


    <!-- Recent Pets -->
    
<div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-5 mb-8">

    <div>
        <h2 class="text-xl font-bold text-[#355B43]">
            Recent Pet Listings
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            View and manage your registered pets.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">

        <a href="{{ route('admin.pets.create') }}"
            class="bg-[#477257] hover:bg-[#355B43] text-white px-5 py-3 rounded-full text-sm font-semibold transition">
            + Add Pet
        </a>

        <a href="{{ route('admin.pets.index') }}"
            class="bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-5 py-3 rounded-full text-sm font-semibold transition">
            Manage All Pets
        </a>

        <a href="{{ route('admin.adoptions.index') }}"
            class="bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-5 py-3 rounded-full text-sm font-semibold transition">
            Manage Applications
        </a>

        <a href="{{ route('admin.shelters.index') }}"
            class="bg-[#DDF1E5] hover:bg-[#C9E6D5] text-[#365B48] px-5 py-3 rounded-full text-sm font-semibold transition">
            Manage Shelters
        </a>

    </div>

</div>


        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead>
                    <tr class="border-b text-sm text-gray-500">
                        <th class="py-4">Pet Name</th>
                        <th class="py-4">Species</th>
                        <th class="py-4">Breed</th>
                        <th class="py-4">Shelter</th>
                        <th class="py-4">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentPets as $pet)
                        <tr class="border-b last:border-0 text-sm">
                            <td class="py-4 font-semibold">{{ $pet->name }}</td>
                            <td class="py-4">{{ $pet->species }}</td>
                            <td class="py-4">{{ $pet->breed ?? 'Mixed Breed' }}</td>
                            <td class="py-4">{{ $pet->shelter->name }}</td>
                            <td class="py-4">
                                <span class="bg-[#E8F1E9] text-[#477257] px-3 py-1 rounded-full text-xs">
                                    {{ $pet->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-500">
                                No pets have been added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>


        <!-- Recent Applications -->
        <div class="bg-white rounded-3xl p-8 mt-8 shadow-sm border border-[#E5EFE7]">

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-[#355B43]">
                        Recent Adoption Applications
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Keep track of people applying to adopt your pets.
                    </p>
                </div>

                <a href="{{ route('admin.adoptions.index') }}"
                    class="text-sm font-semibold text-[#65518B] hover:underline">
                    View All Applications →
                </a>
            </div>

            <div class="divide-y divide-gray-100">

                @forelse ($recentApplications as $adopter)

                    @foreach ($adopter->pets as $pet)

                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 py-5">

                            <div>
                                <p class="font-bold text-[#355B43]">
                                    {{ $adopter->user->name }}
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    Applied for <span class="font-semibold text-[#477257]">{{ $pet->name }}</span>
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $adopter->user->email }}
                                </p>
                            </div>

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

                    <div class="py-10 text-center">
                        <p class="text-gray-500">
                            No adoption applications yet.
                        </p>
                        <p class="text-sm text-gray-400 mt-1">
                            New applications will appear here.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>


</section>

@endsection
