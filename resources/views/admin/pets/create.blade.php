@extends('layouts.app')

@section('title', 'Post a Pet | FurReal')

@section('content')

@php
    $backRoute = auth()->user()->is_admin ? route('admin.pets.index') : route('pets.index');
    $backLabel = auth()->user()->is_admin ? 'Back to Pet Management' : 'Back to Pets';
@endphp

<section class="max-w-4xl mx-auto px-6 py-12">

    <div class="flex flex-col md:flex-row justify-between items-start mb-10">

        <div>
            <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                @can('access-admin') FURREAL ADMINISTRATION @else POST A PET @endcan
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-3">
                Add a New Pet
            </h1>

            <p class="text-gray-500 mt-2">
                Add a new animal to the FurReal adoption listings.
            </p>
        </div>

        <a href="{{ $backRoute }}"
            class="inline-flex items-center gap-2 bg-[#E8F1E9] hover:bg-[#DCEADD] text-[#365B48] px-6 py-3 rounded-full font-bold text-sm transition mt-6 md:mt-12">
            {{ $backLabel }}
        </a>

    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-[#E7EFE8] p-6 md:p-9">

        <div class="mb-8">
            <p class="text-xs font-bold tracking-widest text-[#88A994]">PET INFORMATION</p>
            <h2 class="text-xl font-extrabold text-[#315C49] mt-2">Pet Details</h2>
            <p class="text-sm text-gray-500 mt-1">
                Fill in the required information to register a new pet.
            </p>
        </div>

        <form action="{{ route('pets.store') }}" method="POST">
            @csrf

            @include('admin.pets._form', [
                'buttonText' => 'Add Pet',
                'cancelUrl'  => $backRoute,
            ])
        </form>

    </div>

</section>

@endsection