
@extends('layouts.app')

@section('title', 'Edit Pet | FurReal')

@section('content')
<section class="max-w-4xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('admin.pets.index') }}"
            class="text-[#477257] hover:underline text-sm">
            ← Back to Manage Pets
        </a>

        <h1 class="text-3xl font-bold text-[#355B43] mt-4">
            Edit Pet Details
        </h1>

        <p class="text-gray-500 mt-2">
            Update the information for {{ $pet->name }}.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8">

        <form action="{{ route('admin.pets.update', $pet) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.pets._form', [
                'buttonText' => 'Save Changes'
            ])

        </form>

    </div>

</section>
@endsection
