@php
    $dogImages = [
        1 => 'photo-1552053831-71594a27632d',
        2 => 'photo-1543466835-00a7907e9de1',
        3 => 'photo-1548199973-03cce0bbc87b',
        4 => 'photo-1583337130417-3346a1be7dee',
        5 => 'photo-1551717743-49959800b1f6',
        6 => 'photo-1537151608828-ea2b11777ee8',
        7 => 'photo-1544568100-847a948585b9',
        8 => 'photo-1516734212186-a967f81ad0d7',
        9 => 'photo-1534361960057-19889db9621e',
        10 => 'photo-1517849845537-4d257902454a',
    ];

    $catImages = [
        1 => 'photo-1514888286974-6c03e2ca1dba',
        2 => 'photo-1573865526739-10659fec78a5',
        3 => 'photo-1533738363-b7f9aef128ce',
        4 => 'photo-1511044568932-338cba0ad803',
        5 => 'photo-1495360010541-f48722b34f7d',
        6 => 'photo-1518791841217-8f162f1e1131',
        7 => 'photo-1526336024174-e58f5cdd8e13',
        8 => 'photo-1543852786-1cf6624b9987',
        9 => 'photo-1495360010541-f48722b34f7d',
        10 => 'photo-1513360371669-4adf3dd7dff8',
    ];

    $isCat = strtolower($pet->species) === 'cat';

    $imageId = ($pet->id - 1) % 10 + 1;

    $photo = $isCat
        ? $catImages[$imageId]
        : $dogImages[$imageId];

    $image = "https://images.unsplash.com/{$photo}?auto=format&fit=crop&w=800&q=85";
@endphp

<div class="bg-white rounded-3xl overflow-hidden border border-[#E7EFE8] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

    <!-- Pet Image -->
    <div class="h-56 relative overflow-hidden bg-[#E3EEE5]">

        <img
            src="{{ $image }}"
            alt="{{ $pet->name }} - {{ $pet->species }}"
            class="w-full h-full object-cover hover:scale-105 transition duration-500"
            loading="lazy"
        >

        <!-- Species Badge -->
        <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-[#477257] text-xs font-bold px-4 py-2 rounded-full shadow-sm">
            {{ $pet->species }}
        </span>

        <!-- Availability Badge -->
        <span class="absolute top-4 right-4 bg-[#E8F1E9] text-[#477257] text-xs font-bold px-3 py-2 rounded-full shadow-sm">
            {{ $pet->status }}
        </span>

    </div>

    <!-- Pet Information -->
    <div class="p-5">

        <h3 class="text-xl font-extrabold text-[#315C49]">
            {{ $pet->name }}
        </h3>

        <p class="text-sm text-[#88A994] font-medium mt-1">
            {{ $pet->breed ?? 'Mixed Breed' }}
        </p>

        <div class="flex items-center gap-3 mt-4 text-sm text-gray-500">

            <span> {{ $pet->age ?? 'Unknown' }}
                @if ($pet->age !== null)
                    {{ $pet->age == 1 ? 'year old' : 'years old' }}
                @else
                    age
                @endif
            </span>

            <span class="text-[#C5D6C8]">•</span>

            <span>{{ $pet->gender }}</span>

        </div>

        <div class="border-t border-[#EDF1ED] mt-4 pt-4">

            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">
                Located at
            </p>

            <p class="text-sm text-[#496B59] font-medium mt-1">
                {{ $pet->shelter?->name ?? 'No shelter assigned' }}
            </p>

        </div>

        <a href="{{ route('pets.show', $pet) }}"
           class="block text-center mt-5 bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] py-3 rounded-full font-bold text-sm transition">
            Meet {{ $pet->name }} →
        </a>

    </div>

</div>
