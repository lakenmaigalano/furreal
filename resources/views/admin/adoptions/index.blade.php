
@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-[#365B48]">
                Adoption Applications
            </h1>
            <p class="text-gray-500 mt-2">
                Review and manage pet adoption requests.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="mt-4 md:mt-0 bg-[#DDF1E5] text-[#365B48] px-6 py-3 rounded-full font-semibold hover:bg-[#C9E6D5]">
            Back to Dashboard
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        @forelse ($adopters as $adopter)

            @foreach ($adopter->pets as $pet)

                <div class="p-6 border-b border-gray-100">

                    <div class="flex flex-col md:flex-row justify-between gap-5">

                        <div>
                            <h2 class="text-xl font-bold text-[#365B48]">
                                {{ $pet->name }}
                            </h2>

                            <p class="text-gray-500 text-sm">
                                {{ $pet->species }} - {{ $pet->breed }}
                            </p>

                            <div class="mt-4 space-y-1 text-sm text-gray-600">
                                <p>
                                    <strong>Applicant:</strong>
                                    {{ $adopter->user->name }}
                                </p>

                                <p>
                                    <strong>Email:</strong>
                                    {{ $adopter->user->email }}
                                </p>

                                <p>
                                    <strong>Phone:</strong>
                                    {{ $adopter->phone }}
                                </p>

                                <p>
                                    <strong>Address:</strong>
                                    {{ $adopter->address }}
                                </p>

                                <p>
                                    <strong>Applied On:</strong>
                                    {{ $pet->pivot->applied_on }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 md:min-w-48">

                            <p class="text-sm font-semibold text-gray-500">
                                Application Status
                            </p>

                            <span class="inline-block text-center px-4 py-2 rounded-full text-sm font-bold
                                {{ $pet->pivot->status == 'Approved' ? 'bg-green-100 text-green-700' :
                                ($pet->pivot->status == 'Rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ $pet->pivot->status }}
                            </span>

                            @if ($pet->pivot->status == 'Pending')

                                <form action="{{ route('admin.adoptions.updateStatus', [$adopter, $pet]) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Approved">

                                    <button type="submit"
                                        class="w-full bg-[#B9DCC5] hover:bg-[#A4CFB3] text-[#365B48] py-2 rounded-full font-semibold">
                                        Approve
                                    </button>
                                </form>

                                <form action="{{ route('admin.adoptions.updateStatus', [$adopter, $pet]) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Rejected">

                                    <button type="submit"
                                        class="w-full bg-[#F3D2D2] hover:bg-[#EABBBB] text-[#8B4141] py-2 rounded-full font-semibold">
                                        Reject
                                    </button>
                                </form>

                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        @empty

            <div class="p-10 text-center">
                <p class="text-gray-500">
                    No adoption applications yet.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
