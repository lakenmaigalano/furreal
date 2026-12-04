@extends('layouts.app')

@section('title', 'Shelter Details | FurReal')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-12">

    {{-- Page Heading --}}
    <div class="flex flex-col md:flex-row justify-between items-start mb-10">

        <div>
            <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                FURREAL ADMINISTRATION
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-3">
                {{ $shelter->name }}
            </h1>

            <p class="text-gray-500 mt-2">
                Shelter information and associated pet medical records.
            </p>
        </div>

        <a href="{{ route('admin.shelters.index') }}"
            class="inline-flex items-center gap-2 bg-[#E8F1E9] hover:bg-[#DCEADD] text-[#365B48] px-8 py-5 rounded-full font-bold text-sm transition mt-6 md:mt-12">
            Back to Shelters
        </a>

    </div>


    {{-- Shelter Information --}}
    <div class="bg-white rounded-3xl border border-[#E7EFE8] shadow-sm p-7 md:p-9 mb-12">

        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-7">

            <div>
                <p class="text-xs font-bold tracking-widest text-[#88A994]">
                    SHELTER PROFILE
                </p>

                <h2 class="text-2xl font-extrabold text-[#315C49] mt-2">
                    Shelter Information
                </h2>
            </div>

            <a href="{{ route('admin.shelters.edit', $shelter) }}"
                class="inline-flex justify-center bg-[#E8E0F5] hover:bg-[#D8CBEF] text-[#594477] px-5 py-3 rounded-full text-sm font-bold transition">
                Edit Shelter
            </a>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            {{-- Shelter Name --}}
            <div class="bg-[#F7FAF7] rounded-2xl p-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                    Shelter Name
                </p>

                <p class="text-lg font-bold text-[#315C49] mt-2">
                    {{ $shelter->name }}
                </p>
            </div>

            {{-- Address --}}
            <div class="bg-[#F7FAF7] rounded-2xl p-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                    Address
                </p>

                <p class="text-sm font-semibold text-[#496B59] mt-2">
                    {{ $shelter->address }}
                </p>
            </div>

            {{-- Contact Number --}}
            <div class="bg-[#F7FAF7] rounded-2xl p-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                    Contact Number
                </p>

                <p class="text-lg font-bold text-[#315C49] mt-2">
                    {{ $shelter->contact_number }}
                </p>
            </div>

            {{-- Registered Pets --}}
            <div class="bg-[#E8F2E9] rounded-2xl p-5">
                <p class="text-xs font-bold text-[#64806B] uppercase tracking-wide">
                    Registered Pets
                </p>

                <p class="text-3xl font-extrabold text-[#315C49] mt-2">
                    {{ $shelter->pets->count() }}
                </p>

                <p class="text-xs text-[#64806B] mt-1">
                    {{ $shelter->pets->count() == 1 ? 'Pet registered' : 'Pets registered' }}
                </p>
            </div>

        </div>

    </div>


    {{-- Medical Records Heading --}}
    <div class="mb-7">

        <p class="text-xs font-bold tracking-widest text-[#88A994]">
            PET HEALTH HISTORY
        </p>

        <h2 class="text-2xl md:text-3xl font-extrabold text-[#315C49] mt-2">
            Medical Records
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            Medical information belonging to pets registered under this shelter.
        </p>

    </div>


    {{-- Medical Records --}}
    <div class="space-y-5">

        @forelse ($medicalRecords as $record)

            <div class="bg-white rounded-3xl border border-[#E7EFE8] shadow-sm p-6 md:p-8">

                <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mb-6">

                    <div>
                        <p class="text-xs font-bold tracking-widest text-[#88A994] uppercase">
                            Pet
                        </p>

                        <h3 class="text-xl font-extrabold text-[#315C49] mt-2">
                            {{ $record->pet->name }}
                        </h3>
                    </div>

                    <span class="inline-flex items-center bg-[#E8F2E9] text-[#477257] px-4 py-2 rounded-full text-xs font-bold">
                        Medical Record
                    </span>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    {{-- Medical Condition --}}
                    <div class="bg-[#F7FAF7] rounded-2xl p-5">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                            Medical Condition
                        </p>

                        <p class="text-sm font-semibold text-[#496B59] mt-3 leading-relaxed">
                            {{ $record->medical_condition }}
                        </p>
                    </div>

                    {{-- Treatment --}}
                    <div class="bg-[#F7FAF7] rounded-2xl p-5">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                            Treatment
                        </p>

                        <p class="text-sm font-semibold text-[#496B59] mt-3 leading-relaxed">
                            {{ $record->treatment }}
                        </p>
                    </div>

                    {{-- Record Date --}}
                    <div class="bg-[#F7FAF7] rounded-2xl p-5">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                            Record Date
                        </p>

                        <p class="text-sm font-bold text-[#315C49] mt-3">
                            {{ $record->record_date->format('F d, Y') }}
                        </p>
                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-3xl border border-[#E7EFE8] shadow-sm p-12 text-center">

                <div class="text-5xl mb-5">🩺</div>

                <h3 class="text-xl font-extrabold text-[#315C49]">
                    No Medical Records Found
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    There are currently no medical records associated with this shelter.
                </p>

            </div>

        @endforelse

    </div>

</section>
@endsection

