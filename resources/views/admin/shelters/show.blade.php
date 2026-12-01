
@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-[#365B48]">
                {{ $shelter->name }}
            </h1>
            <p class="text-gray-500 mt-2">
                Shelter Details and Medical Records
            </p>
        </div>

        <a href="{{ route('admin.shelters.index') }}"
           class="mt-4 md:mt-0 bg-[#DDF1E5] text-[#365B48] px-6 py-3 rounded-full font-semibold">
            Back to Shelters
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
        <h2 class="text-xl font-bold text-[#365B48] mb-4">
            Shelter Information
        </h2>

        <p><strong>Name:</strong> {{ $shelter->name }}</p>
        <p><strong>Address:</strong> {{ $shelter->address }}</p>
        <p><strong>Contact:</strong> {{ $shelter->contact_number }}</p>
        <p><strong>Total Pets:</strong> {{ $shelter->pets->count() }}</p>
    </div>

    <h2 class="text-2xl font-bold text-[#365B48] mb-5">
        Medical Records
    </h2>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        @forelse ($medicalRecords as $record)

            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-[#365B48]">
                    {{ $record->pet->name }}
                </h3>

                <p class="text-gray-600 mt-2">
                    <strong>Condition:</strong>
                    {{ $record->medical_condition }}
                </p>

                <p class="text-gray-600">
                    <strong>Treatment:</strong>
                    {{ $record->treatment }}
                </p>

                <p class="text-gray-600">
                    <strong>Record Date:</strong>
                    {{ $record->record_date->format('F d, Y') }}
                </p>
            </div>

        @empty

            <div class="p-8 text-center text-gray-500">
                No medical records found for this shelter.
            </div>

        @endforelse

    </div>

</div>

@endsection
