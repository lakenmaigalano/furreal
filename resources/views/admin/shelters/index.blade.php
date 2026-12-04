@extends('layouts.app')

@section('title', 'Manage Shelters | FurReal')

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
            Shelter Management
        </h1>

        <p class="text-gray-500 mt-2">
            Manage registered shelters and monitor their pet listings.
        </p>

        <a href="{{ route('admin.shelters.create') }}"
           class="inline-flex mt-5 justify-center items-center bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-7 py-3.5 rounded-full font-bold transition shadow-sm">
            + Add New Shelter
        </a>
    </div>

    <!-- Right Side -->
    <a href="{{ route('admin.dashboard') }}"
       class="inline-flex justify-center items-center bg-[#E8F2E9] hover:bg-[#D7E9DA] text-[#477257] px-7 py-4 rounded-full font-bold transition">
         Back to Dashboard
    </a>

    </div>


    <!-- Shelter Directory -->
    <div class="bg-white rounded-3xl shadow-sm border border-[#E7EFE8] overflow-hidden">

        <!-- Table Heading -->
        <div class="p-6 md:p-8 border-b border-[#EDF1ED]">

            <p class="text-xs font-bold tracking-widest text-[#88A994]">
                REGISTERED LOCATIONS
            </p>

            <div class="mt-2">
                <h2 class="text-2xl font-extrabold text-[#315C49]">
                    Shelter Directory
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    View and manage all shelters registered in FurReal.
                </p>
            </div>

        </div>


        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-[#F0F7F1] text-[#496B59] text-xs uppercase tracking-wide">

                    <tr>
                        <th class="px-6 py-5">Shelter Name</th>
                        <th class="px-6 py-5">Address</th>
                        <th class="px-6 py-5">Contact Number</th>
                        <th class="px-6 py-5">Total Pets</th>
                        <th class="px-6 py-5">Actions</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse ($shelters as $shelter)

                        <tr class="border-b border-[#EDF1ED] hover:bg-[#FAFCFA] transition">

                            <!-- Shelter Name -->
                            <td class="px-6 py-5">

                                <p class="font-bold text-[#315C49]">
                                    {{ $shelter->name }}
                                </p>

                            </td>


                            <!-- Address -->
                            <td class="px-6 py-5 text-sm text-gray-600 min-w-[200px]">
                                {{ $shelter->address }}
                            </td>


                            <!-- Contact -->
                            <td class="px-6 py-5 text-sm text-gray-600 whitespace-nowrap">
                                {{ $shelter->contact_number }}
                            </td>


                            <!-- Pet Count -->
                            <td class="px-6 py-5">

                                <span class="inline-flex items-center bg-[#E8F2E9] text-[#477257] px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap">
                                    {{ $shelter->pets_count }}
                                    {{ $shelter->pets_count == 1 ? 'Pet' : 'Pets' }}
                                </span>

                            </td>


                            <!-- Actions -->
                            <td class="px-6 py-5">

                                <div class="flex flex-wrap items-center gap-2">

                                    <a href="{{ route('admin.shelters.show', $shelter) }}"
                                       class="bg-[#DDF1E5] hover:bg-[#C9E6D5] text-[#365B48] px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition">
                                        View Details
                                    </a>


                                    <a href="{{ route('admin.shelters.edit', $shelter) }}"
                                       class="bg-[#E8E0F5] hover:bg-[#D8CBEF] text-[#594477] px-4 py-2 rounded-full text-xs font-bold transition">
                                        Edit
                                    </a>


                                    <form action="{{ route('admin.shelters.destroy', $shelter) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete {{ $shelter->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-[#F8DEDE] hover:bg-[#F0CACA] text-[#984747] px-4 py-2 rounded-full text-xs font-bold transition">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">

                                <div class="text-5xl mb-4">🏠</div>

                                <h3 class="text-xl font-extrabold text-[#315C49]">
                                    No Shelters Found
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    Start by adding a shelter to your FurReal directory.
                                </p>

                                <a href="{{ route('admin.shelters.create') }}"
                                   class="inline-block mt-5 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-6 py-3 rounded-full font-bold transition">
                                    + Add New Shelter
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- Pagination -->
        <div class="p-6 md:p-8 border-t border-[#EDF1ED]">
            {{ $shelters->links() }}
        </div>

    </div>



</section>

@endsection

