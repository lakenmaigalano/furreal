@extends('layouts.app')

@section('title', 'Edit Shelter | FurReal')

@section('content')
<section class="max-w-3xl mx-auto px-6 py-12">

    {{-- Page Heading --}}
    <div class="flex flex-col md:flex-row justify-between items-start mb-10">

        {{-- Left Side --}}
        <div>
            <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                FURREAL ADMINISTRATION
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-3">
                Edit Shelter
            </h1>

            <p class="text-gray-500 mt-2">
                Update the information for {{ $shelter->name }}.
            </p>
        </div>

        {{-- Right Side --}}
        <a href="{{ route('admin.shelters.index') }}"
            class="inline-flex items-center gap-2 bg-[#E8F1E9] hover:bg-[#DCEADD] text-[#365B48] px-8 py-5 rounded-full font-bold text-sm transition mt-6 md:mt-12">
            Back to Shelter Management
        </a>

    </div>

    {{-- Shelter Form --}}
    <div class="bg-white rounded-3xl shadow-sm border border-[#E7EFE8] p-6 md:p-9">

        <div class="mb-8">
            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                SHELTER INFORMATION
            </p>

            <h2 class="text-xl font-extrabold text-[#315C49] mt-2">
                Shelter Details
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Update the shelter's information below.
            </p>
        </div>

        <form action="{{ route('admin.shelters.update', $shelter) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.shelters._form', [
                'buttonText' => 'Save Changes'
            ])

        </form>

    </div>

</section>
@endsection
