@extends('layouts.app')

@section('title', $pet->name . ' | FurReal')

@section('content')

@php
    $dogImages = [
        'photo-1552053831-71594a27632d',
        'photo-1543466835-00a7907e9de1',
        'photo-1548199973-03cce0bbc87b',
        'photo-1583337130417-3346a1be7dee',
        'photo-1551717743-49959800b1f6',
        'photo-1537151608828-ea2b11777ee8',
        'photo-1544568100-847a948585b9',
        'photo-1516734212186-a967f81ad0d7',
        'photo-1534361960057-19889db9621e',
        'photo-1517849845537-4d257902454a',
    ];

    $catImages = [
        'photo-1514888286974-6c03e2ca1dba',
        'photo-1573865526739-10659fec78a5',
        'photo-1533738363-b7f9aef128ce',
        'photo-1511044568932-338cba0ad803',
        'photo-1495360010541-f48722b34f7d',
        'photo-1518791841217-8f162f1e1131',
        'photo-1526336024174-e58f5cdd8e13',
        'photo-1543852786-1cf6624b9987',
        'photo-1495360010541-f48722b34f7d',
        'photo-1513360371669-4adf3dd7dff8',
    ];

    $isCat = strtolower($pet->species) === 'cat';
    $imageIndex = ($pet->id - 1) % 10;

    $photo = $isCat
        ? $catImages[$imageIndex]
        : $dogImages[$imageIndex];

    $image = "https://images.unsplash.com/{$photo}?auto=format&fit=crop&w=1200&q=85";
@endphp

<section class="max-w-7xl mx-auto px-6 py-10">

    <!-- Back Button -->
    <a href="{{ route('pets.index') }}"
       class="inline-flex items-center gap-2 text-[#477257] font-semibold hover:text-[#315C49] transition">
        ← Back to available pets
    </a>


    <!-- Pet Profile -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8 items-start">

        <!-- Pet Photo -->
        <div class="rounded-[2rem] overflow-hidden bg-[#DFEDE1] shadow-sm">

            <img
                src="{{ $image }}"
                alt="{{ $pet->name }} - {{ $pet->species }}"
                class="w-full h-[400px] md:h-[550px] object-cover"
            >

        </div>


        <!-- Pet Information -->
        <div class="bg-white rounded-[2rem] p-7 md:p-10 shadow-sm border border-[#E7EFE8]">

            <!-- Badges -->
            <div class="flex flex-wrap items-center gap-3">

                <span class="bg-[#E8F1E9] text-[#477257] px-4 py-2 rounded-full text-xs font-bold">
                    {{ $pet->species }}
                </span>

                <span class="px-4 py-2 rounded-full text-xs font-bold
                    {{ $pet->status == 'Available' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $pet->status }}
                </span>

            </div>


            <!-- Name -->
            <h1 class="text-4xl md:text-5xl font-extrabold text-[#315C49] mt-6">
                Meet {{ $pet->name }}
            </h1>

            <p class="text-[#88A994] font-semibold mt-2">
                {{ $pet->breed ?? 'Mixed Breed' }}
            </p>

            <p class="text-gray-500 mt-5 leading-relaxed">
                {{ $pet->description ?? 'Every pet has a special personality. Come meet ' . $pet->name . ' and discover your new best friend.' }}
            </p>


            <!-- Pet Details -->
            <div class="grid grid-cols-2 gap-4 mt-8">

                <div class="bg-[#F0F7F1] p-5 rounded-2xl">

                    <p class="text-xs font-bold uppercase tracking-wide text-[#88A994]">
                        Age
                    </p>

                    <p class="text-lg font-extrabold text-[#315C49] mt-2">
                        @if ($pet->age !== null)
                            {{ $pet->age }} {{ $pet->age == 1 ? 'year old' : 'years old' }}
                        @else
                            Unknown
                        @endif
                    </p>

                </div>


                <div class="bg-[#F0F7F1] p-5 rounded-2xl">

                    <p class="text-xs font-bold uppercase tracking-wide text-[#88A994]">
                        Gender
                    </p>

                    <p class="text-lg font-extrabold text-[#315C49] mt-2">
                        {{ $pet->gender }}
                    </p>

                </div>

            </div>


            <!-- Shelter Information -->
            <div class="mt-8 border-t border-[#EDF1ED] pt-7">

                <h2 class="text-lg font-extrabold text-[#315C49]">
                    Shelter Information
                </h2>

                @if ($pet->shelter)

                    <div class="bg-[#F8FAF8] rounded-2xl p-5 mt-4">

                        <p class="font-bold text-[#477257]">
                            {{ $pet->shelter->name }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ $pet->shelter->address }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">
                            Contact: {{ $pet->shelter->contact_number }}
                        </p>

                    </div>

                @else

                    <p class="text-gray-500 mt-3">
                        No shelter information available.
                    </p>

                @endif

            </div>


            <!-- Adoption Button -->
            <div class="mt-8">

                @if ($pet->status == 'Available')

                        @auth
                        @if ($currentUserHasApplied)
                            <form method="POST" action="{{ route('adoptions.destroy', $pet) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="block text-center w-full bg-gray-200 hover:bg-gray-300 text-gray-700 py-4 rounded-full font-extrabold transition">
                                    Withdraw Application
                                </button>
                            </form>
                        @else
                            <a href="{{ route('adoptions.create', $pet) }}"
                               class="block text-center w-full bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] py-4 rounded-full font-extrabold transition shadow-sm">
                                Apply for Adoption →
                            </a>
                        @endif

                    @else

                        <a href="{{ route('login') }}"
                           class="block text-center w-full bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] py-4 rounded-full font-extrabold transition shadow-sm">
                            Log in to Adopt →
                        </a>

                        <p class="text-xs text-gray-400 text-center mt-3">
                            You need an account to submit an adoption application.
                        </p>

                    @endauth

                @else

                    <div class="bg-gray-100 text-gray-600 p-4 rounded-2xl text-center">
                        This pet is currently unavailable for adoption.
                    </div>

                @endif

            </div>

            {{-- Owner / admin controls --}}
            @can('manage-pet', $pet)
                <div class="mt-6 flex flex-wrap gap-3 border-t border-[#EDF1ED] pt-6">
                    <a href="{{ route('pets.edit', $pet) }}"
                       class="bg-[#E8F1E9] hover:bg-[#DCEADD] text-[#365B48] px-6 py-3 rounded-full font-bold text-sm transition">
                        Edit Pet
                    </a>

                    <form method="POST" action="{{ route('pets.destroy', $pet) }}"
                          onsubmit="return confirm('Delete this pet?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-100 hover:bg-red-200 text-red-700 px-6 py-3 rounded-full font-bold text-sm transition">
                            Delete Pet
                        </button>
                    </form>
                </div>
            @endcan

        </div>

    </div>


    <!-- Medical History -->
    <section class="mt-14">

        <div class="mb-7">

            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                HEALTH AND WELLNESS
            </p>

            <h2 class="text-3xl font-extrabold text-[#315C49] mt-2">
                {{ $pet->name }}'s Medical History
            </h2>

            <p class="text-gray-500 mt-2">
                Health records and veterinary updates for this pet.
            </p>

        </div>


        <div class="bg-white rounded-[2rem] p-7 md:p-9 shadow-sm border border-[#E7EFE8]">

            <div class="space-y-4">

                @forelse ($pet->medicalRecords as $record)

                    <div class="bg-[#F0F7F1] rounded-2xl p-6">

                        <div class="flex flex-col sm:flex-row sm:justify-between gap-2">

                            <h3 class="font-extrabold text-[#315C49]">
                                {{ $record->medical_condition }}
                            </h3>

                            <span class="text-sm text-[#88A994] font-semibold">
                                {{ $record->record_date->format('M d, Y') }}
                            </span>

                        </div>

                        <p class="text-gray-600 text-sm mt-3 leading-relaxed">
                            {{ $record->treatment }}
                        </p>

                    </div>

                @empty

                    <div class="text-center py-10">

                        <p class="text-4xl">🩺</p>

                        <h3 class="font-bold text-[#315C49] mt-4">
                            No medical records yet
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            There are currently no medical updates available for {{ $pet->name }}.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

</section>

@endsection