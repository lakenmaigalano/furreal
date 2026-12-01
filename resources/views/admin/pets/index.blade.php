
@extends('layouts.app')

@section('title', 'Manage Pets | FurReal')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-10">

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">
        <div>
            <p class="text-sm font-semibold text-[#88A994]">FURREAL ADMIN</p>
            <h1 class="text-3xl font-extrabold mt-2">Pet Management</h1>
            <p class="text-gray-500 mt-2">Manage your registered pet listings.</p>
        </div>

        <a href="{{ route('admin.pets.create') }}"
           class="bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-6 py-3 rounded-full font-semibold text-center">
            + Add New Pet
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-3xl p-6 shadow-sm mb-8">
        <form action="{{ route('admin.pets.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search pet name..."
                class="border border-gray-200 rounded-xl px-4 py-3"
            >

            <select name="species" class="border border-gray-200 rounded-xl px-4 py-3">
                <option value="">All Species</option>
                <option value="Dog" {{ request('species') == 'Dog' ? 'selected' : '' }}>Dogs</option>
                <option value="Cat" {{ request('species') == 'Cat' ? 'selected' : '' }}>Cats</option>
            </select>

            <select name="status" class="border border-gray-200 rounded-xl px-4 py-3">
                <option value="">All Statuses</option>
                <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Adopted" {{ request('status') == 'Adopted' ? 'selected' : '' }}>Adopted</option>
            </select>

            <button type="submit"
                    class="bg-[#315C49] hover:bg-[#254B3D] text-white rounded-xl font-semibold py-3">
                Apply Filters
            </button>
        </form>
    </div>

    <!-- Pet Table -->
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-bold">Registered Pets</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $pets->total() }} pets found
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-[#F0F7F1] text-gray-600 text-sm">
                    <tr>
                        <th class="p-5">Pet Name</th>
                        <th class="p-5">Species</th>
                        <th class="p-5">Breed</th>
                        <th class="p-5">Shelter</th>
                        <th class="p-5">Status</th>
                        <th class="p-5">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pets as $pet)
                        <tr class="border-b border-gray-100 text-sm">

                            <td class="p-5 font-semibold">{{ $pet->name }}</td>
                            <td class="p-5">{{ $pet->species }}</td>
                            <td class="p-5">{{ $pet->breed ?? 'Mixed Breed' }}</td>
                            <td class="p-5">{{ $pet->shelter->name }}</td>

                            <td class="p-5">
                                <span class="bg-[#E8F1E9] text-[#477257] px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $pet->status }}
                                </span>
                            </td>

                            <td class="p-5">
                                <div class="flex items-center gap-3">

                                    <a href="{{ route('admin.pets.edit', $pet) }}"
                                       class="text-[#477257] font-semibold hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.pets.destroy', $pet) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this pet?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-500 font-semibold hover:underline">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-gray-500">
                                No pets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="p-6">
            {{ $pets->links() }}
        </div>

    </div>

    <a href="{{ route('admin.dashboard') }}"
       class="inline-block mt-6 text-[#477257] font-semibold hover:underline">
        ← Back to Dashboard
    </a>

</section>

@endsection
