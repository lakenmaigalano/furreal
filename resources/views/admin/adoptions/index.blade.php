@extends('layouts.app')

@section('title', 'Adoption Applications | FurReal')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-12">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between md:items-center gap-5 mb-10">

        <div>
            <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                APPLICATION MANAGEMENT
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-2">
                Adoption Applications
            </h1>

            <p class="text-gray-500 mt-2">
                Review applicants and manage their adoption requests.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex justify-center items-center bg-[#E8F2E9] hover:bg-[#D7E9DA] text-[#477257] px-6 py-3 rounded-full font-bold transition">
             Back to Dashboard
        </a>

    </div>


    <!-- Applications -->
    <div class="space-y-6">

        @forelse ($adopters as $adopter)

            @foreach ($adopter->pets as $pet)

                <div class="bg-white rounded-3xl border border-[#E7EFE8] shadow-sm overflow-hidden">

                    <div class="p-6 md:p-8">

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                            <!-- Pet Information -->
                            <div class="lg:col-span-1">

                                <p class="text-xs font-bold tracking-widest text-[#88A994] uppercase">
                                    Pet Requested
                                </p>

                                <h2 class="text-2xl font-extrabold text-[#315C49] mt-3">
                                    {{ $pet->name }}
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $pet->species }} · {{ $pet->breed ?? 'Mixed Breed' }}
                                </p>

                                <div class="mt-5 flex flex-wrap gap-2">

                                    <span class="bg-[#E8F2E9] text-[#477257] px-4 py-2 rounded-full text-xs font-bold">
                                        {{ $pet->gender }}
                                    </span>

                                    <span class="bg-[#F0F5F1] text-[#64806B] px-4 py-2 rounded-full text-xs font-bold">
                                        @if ($pet->age !== null)
                                            {{ $pet->age }} {{ $pet->age == 1 ? 'year old' : 'years old' }}
                                        @else
                                            Unknown age
                                        @endif
                                    </span>

                                </div>

                                <div class="mt-6 pt-5 border-t border-[#EDF1ED]">

                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                                        Application Date
                                    </p>

                                    <p class="text-sm font-semibold text-[#496B59] mt-2">
                                        {{ \Carbon\Carbon::parse($pet->pivot->applied_on)->format('M d, Y') }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ \Carbon\Carbon::parse($pet->pivot->applied_on)->format('h:i A') }}
                                    </p>

                                </div>

                            </div>


                            <!-- Applicant Information -->
                            <div class="lg:col-span-1">

                                <p class="text-xs font-bold tracking-widest text-[#88A994] uppercase">
                                    Applicant Details
                                </p>

                                <div class="mt-4 space-y-4">

                                    <div>
                                        <p class="text-xs text-gray-400">Full Name</p>
                                        <p class="font-bold text-[#365B48] mt-1">
                                            {{ $adopter->user->name }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-400">Email Address</p>
                                        <p class="text-sm text-gray-600 mt-1 break-all">
                                            {{ $adopter->user->email }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-400">Contact Number</p>
                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ $adopter->phone }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-400">Home Address</p>
                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ $adopter->address }}
                                        </p>
                                    </div>

                                </div>

                            </div>


                            <!-- Application Status -->
                            <div class="lg:col-span-1 lg:border-l lg:border-[#EDF1ED] lg:pl-8">

                                <p class="text-xs font-bold tracking-widest text-[#88A994] uppercase">
                                    Application Status
                                </p>

                                <div class="mt-4">

                                    <span class="inline-flex items-center px-5 py-2 rounded-full text-sm font-bold
                                        {{ $pet->pivot->status == 'Approved' ? 'bg-green-100 text-green-700' :
                                        ($pet->pivot->status == 'Rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">

                                        {{ $pet->pivot->status }}

                                    </span>

                                </div>


                                @if ($pet->pivot->status == 'Pending')

                                    <p class="text-sm text-gray-500 mt-5 mb-4">
                                        Review this application and select an action.
                                    </p>

                                    <div class="space-y-3">

                                        <!-- Approve -->
                                        <form action="{{ route('admin.adoptions.updateStatus', [$adopter, $pet]) }}"
                                              method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="Approved">

                                            <button type="submit"
                                                class="w-full bg-[#B9DCC5] hover:bg-[#A4CFB3] text-[#365B48] py-3 rounded-full font-bold transition">
                                                ✓ Approve Application
                                            </button>

                                        </form>


                                        <!-- Reject -->
                                        <form action="{{ route('admin.adoptions.updateStatus', [$adopter, $pet]) }}"
                                              method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="Rejected">

                                            <button type="submit"
                                                class="w-full bg-[#F3D2D2] hover:bg-[#EABBBB] text-[#8B4141] py-3 rounded-full font-bold transition">
                                                ✕ Reject Application
                                            </button>

                                        </form>

                                    </div>

                                @else

                                    <p class="text-sm text-gray-400 mt-5">
                                        This application has already been reviewed.
                                    </p>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        @empty

            <!-- Empty State -->
            <div class="bg-white border border-[#E7EFE8] rounded-3xl p-12 text-center">

                <div class="text-5xl mb-5">
                    🐾
                </div>

                <h2 class="text-xl font-extrabold text-[#315C49]">
                    No Applications Yet
                </h2>

                <p class="text-gray-500 mt-2">
                    Adoption requests will appear here once users submit their applications.
                </p>

            </div>

        @endforelse
    </div>

    <div class="mt-8">
        {{ $adopters->links() }}
    </div>

</div>

@endsection

