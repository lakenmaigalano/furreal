@extends('layouts.app')

@section('title', 'Manage Pets | FurReal')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-12">

    <!-- Page Heading -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-5 mb-10">

        <!-- Left Side -->
        <div>
            <p class="text-xs font-bold tracking-[0.2em] text-[#88A994]">
                FURREAL ADMINISTRATION
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#315C49] mt-3">
                Pet Management
            </h1>

            <p class="text-gray-500 mt-2">
                Manage pet profiles, update information, and monitor listing statuses.
            </p>

            <a href="{{ route('pets.create') }}"
            class="inline-flex mt-5 justify-center items-center bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-7 py-3.5 rounded-full font-bold transition shadow-sm">
                + Add New Pet
            </a>
        </div>

        <!-- Right Side -->
        <a href="{{ route('admin.dashboard') }}"
        class="inline-flex justify-center items-center bg-[#E8F2E9] hover:bg-[#D7E9DA] text-[#477257] px-7 py-4 rounded-full font-bold transition">
             Back to Dashboard
        </a>

    </div>


    <!-- Search and Filters -->
    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-[#E7EFE8] mb-8">

        <div class="mb-6">
            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                LISTING CONTROLS
            </p>

            <h2 class="text-xl font-extrabold text-[#315C49] mt-2">
                Search and Filter Pets
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Find specific pets using their name, species, or current status.
            </p>
        </div>


        <form action="{{ route('admin.pets.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Search -->
            <div>
                <label class="block text-sm font-bold text-[#496B59] mb-2">
                    Pet Name
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search pet name..."
                    class="w-full bg-[#F8FAF8] border border-[#E3EDE5] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A8C5AE] transition"
                >
            </div>


            <!-- Species -->
            <div>
                <label class="block text-sm font-bold text-[#496B59] mb-2">
                    Species
                </label>

                <select name="species"
                        class="w-full bg-[#F8FAF8] border border-[#E3EDE5] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A8C5AE] transition">

                    <option value="">All Species</option>

                    <option value="Dog" {{ request('species') == 'Dog' ? 'selected' : '' }}>
                        Dogs
                    </option>

                    <option value="Cat" {{ request('species') == 'Cat' ? 'selected' : '' }}>
                        Cats
                    </option>

                </select>
            </div>


            <!-- Status -->
            <div>
                <label class="block text-sm font-bold text-[#496B59] mb-2">
                    Listing Status
                </label>

                <select name="status"
                        class="w-full bg-[#F8FAF8] border border-[#E3EDE5] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A8C5AE] transition">

                    <option value="">All Statuses</option>

                    <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="Adopted" {{ request('status') == 'Adopted' ? 'selected' : '' }}>
                        Adopted
                    </option>

                </select>
            </div>


            <!-- Buttons -->
            <div class="flex items-end gap-2">

                <button type="submit"
                        class="flex-1 bg-[#315C49] hover:bg-[#254B3D] text-white rounded-xl font-bold py-3 transition">
                    Apply Filters
                </button>

                <a href="{{ route('admin.pets.index') }}"
                   class="px-4 py-3 rounded-xl border border-[#E3EDE5] text-[#477257] font-semibold hover:bg-[#F0F7F1] transition">
                    Reset
                </a>

            </div>

        </form>

    </div>


    <!-- Registered Pets Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-[#E7EFE8] overflow-hidden">

        <!-- Table Heading -->
        <div class="p-6 md:p-8 border-b border-[#EDF1ED]">

            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                PET DIRECTORY
            </p>

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-2 mt-2">

                <div>
                    <h2 class="text-2xl font-extrabold text-[#315C49]">
                        Registered Pets
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage all pet listings in the system.
                    </p>
                </div>

                <span class="bg-[#E8F2E9] text-[#477257] px-5 py-2 rounded-full text-sm font-bold">
                    {{ $pets->total() }} {{ $pets->total() == 1 ? 'pet' : 'pets' }} found
                </span>

            </div>

        </div>


        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-[#F0F7F1] text-[#496B59] text-xs uppercase tracking-wide">

                    <tr>
                        <th class="px-6 py-5">Pet Name</th>
                        <th class="px-6 py-5">Species</th>
                        <th class="px-6 py-5">Breed</th>
                        <th class="px-6 py-5">Shelter</th>
                        <th class="px-6 py-5">Status</th>
                        <th class="px-6 py-5">Actions</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse ($pets as $pet)

                        <tr class="border-b border-[#EDF1ED] hover:bg-[#FAFCFA] transition">

                            <td class="px-6 py-5">
                                <p class="font-bold text-[#315C49]">
                                    {{ $pet->name }}
                                </p>
                            </td>

                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $pet->species }}
                            </td>

                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $pet->breed ?? 'Mixed Breed' }}
                            </td>

                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $pet->shelter?->name ?? 'No shelter assigned' }}
                            </td>

                            <td class="px-6 py-5">

                                <span class="inline-flex px-4 py-2 rounded-full text-xs font-bold
                                    {{ $pet->status == 'Available' ? 'bg-green-100 text-green-700' :
                                    ($pet->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' :
                                    'bg-purple-100 text-purple-700') }}">

                                    {{ $pet->status }}

                                </span>

                            </td>

                            <td class="px-6 py-5">

                                <div class="flex items-center gap-4">

                                    <a href="{{ route('pets.edit', $pet) }}"
                                       class="text-[#477257] font-bold hover:text-[#254B3D] hover:underline">
                                        Edit
                                    </a>


                                    <form action="{{ route('pets.destroy', $pet) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete {{ $pet->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-500 font-bold hover:text-red-700 hover:underline">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">

                                <div class="text-5xl mb-4">🐾</div>

                                <h3 class="text-xl font-extrabold text-[#315C49]">
                                    No Pets Found
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    Try changing your search or filter settings.
                                </p>

                                <a href="{{ route('admin.pets.index') }}"
                                   class="inline-block mt-5 bg-[#E8F2E9] hover:bg-[#D7E9DA] text-[#477257] px-6 py-3 rounded-full font-bold transition">
                                    View All Pets
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- Pagination -->
        <div class="p-6 md:p-8 border-t border-[#EDF1ED]">
            {{ $pets->links() }}
        </div>

        <p class="pb-6 text-center text-xs text-gray-400">Queries on this page: {{ $queryCount }}</p>

    </div>


</section>

@endsection