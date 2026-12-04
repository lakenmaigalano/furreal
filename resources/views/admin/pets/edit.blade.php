@extends('layouts.app')

@section('title', 'Edit Pet | FurReal')

@section('content')

@php
    $isAdmin = auth()->user()->is_admin;
    $backRoute = $isAdmin ? route('admin.pets.index') : route('pets.show', $pet);
    $backLabel = $isAdmin ? 'Back to Pet Management' : 'Back to Pet';
@endphp

<section class="max-w-4xl mx-auto px-6 py-12">

    {{-- Page Heading --}}
    <div class="flex flex-col md:flex-row justify-between items-start mb-10">

        {{-- Left Side --}}
        <div>
            <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                @can('access-admin') FURREAL ADMINISTRATION @else YOUR PET LISTING @endcan
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-3">
                Edit Pet Details
            </h1>

            <p class="text-gray-500 mt-2">
                Update the information for {{ $pet->name }}.
            </p>
        </div>

        {{-- Right Side --}}
        <a href="{{ $backRoute }}"
            class="inline-flex items-center gap-2 bg-[#E8F1E9] hover:bg-[#DCEADD] text-[#365B48] px-6 py-3 rounded-full font-bold text-sm transition mt-6 md:mt-12">
            {{ $backLabel }}
        </a>

    </div>

    {{-- Edit Form --}}
    <div class="bg-white rounded-3xl shadow-sm border border-[#E7EFE8] p-6 md:p-9">

        <div class="mb-8">
            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                PET INFORMATION
            </p>

            <h2 class="text-xl font-extrabold text-[#315C49] mt-2">
                Pet Details
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Make the necessary changes to this pet's information.
            </p>
        </div>

        <form action="{{ route('pets.update', $pet) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.pets._form', [
                'buttonText' => 'Save Changes',
                'cancelUrl'  => $backRoute,
            ])

        </form>

    </div>

</section>
@endsection