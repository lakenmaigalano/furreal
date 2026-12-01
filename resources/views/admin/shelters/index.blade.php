
@extends('layouts.app')

@section('title', 'Manage Shelters | FurReal')

@section('content')
<section class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-[#355B43]">
                Manage Shelters
            </h1>
            <p class="text-gray-500 mt-2">
                Manage the shelters registered in FurReal.
            </p>
        </div>

        <a href="{{ route('admin.shelters.create') }}"
            class="bg-[#477257] text-white px-5 py-3 rounded-xl font-semibold hover:bg-[#355B43]">
            + Add New Shelter
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-[#E8F2E9] text-[#355B43]">
                    <tr>
                        <th class="p-4">Shelter Name</th>
                        <th class="p-4">Address</th>
                        <th class="p-4">Contact Number</th>
                        <th class="p-4">Total Pets</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($shelters as $shelter)
                        <tr class="border-t border-gray-100">
                            <td class="p-4 font-semibold text-[#355B43]">
                                {{ $shelter->name }}
                            </td>

                            <td class="p-4 text-gray-600">
                                {{ $shelter->address }}
                            </td>

                            <td class="p-4 text-gray-600">
                                {{ $shelter->contact_number }}
                            </td>

                            <td class="p-4">
                                <span class="bg-[#E8F2E9] text-[#355B43] px-3 py-1 rounded-full text-sm">
                                    {{ $shelter->pets_count }} pets
                                </span>
                            </td>

                            <td class="p-4 whitespace-nowrap min-w-[300px]">
                                <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.shelters.show', $shelter) }}"
                                    class="bg-[#DDF1E5] hover:bg-[#C9E6D5] text-[#365B48] px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition">
                                    View Details
                                </a>

                                <a href="{{ route('admin.shelters.edit', $shelter) }}"
                                    class="bg-[#E8E0F5] hover:bg-[#D8CBEF] text-[#594477] px-4 py-2 rounded-full text-sm font-semibold transition">
                                    Edit
                                </a>

                                <form action="{{ route('admin.shelters.destroy', $shelter) }}"
                                    method="POST" class="inline"
                                    onsubmit="return confirm('Delete this shelter?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="bg-[#F8DEDE] hover:bg-[#F0CACA] text-[#984747] px-4 py-2 rounded-full text-sm font-semibold transition">
                                        Delete
                                    </button>

                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                No shelters found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="p-4">
            {{ $shelters->links() }}
        </div>

    </div>

</section>
@endsection

