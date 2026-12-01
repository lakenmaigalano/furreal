
@extends('layouts.app')

@section('title', 'Add Shelter | FurReal')

@section('content')
<section class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('admin.shelters.index') }}"
            class="text-[#477257] hover:underline text-sm">
            ← Back to Manage Shelters
        </a>

        <h1 class="text-3xl font-bold text-[#355B43] mt-4">
            Add a New Shelter
        </h1>

        <p class="text-gray-500 mt-2">
            Register a shelter to manage its pets in FurReal.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8">

        <form action="{{ route('admin.shelters.store') }}" method="POST">
            @csrf

            @include('admin.shelters._form', [
                'buttonText' => 'Add Shelter'
            ])

        </form>

    </div>

</section>
@endsection
