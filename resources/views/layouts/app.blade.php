<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FurReal - Find Your Forever Friend')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F0F7F1] text-[#254B3D] antialiased">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E3EDE5]">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-[#315C49]">
                FurReal<span class="text-[#A8C5AE]">.</span>
                <span class="block text-[10px] font-medium tracking-[0.2em] text-[#88A994] uppercase">
                    Find your forever friend
                </span>
            </a>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-[#496B59]">
                <a href="{{ route('home') }}" class="hover:text-[#88A994] transition">Home</a>
                <a href="{{ route('pets.index') }}" class="hover:text-[#88A994] transition">Adopt</a>
                <a href="{{ route('pet-care') }}" class="hover:text-[#88A994] transition">Pet Care</a>
                <a href="{{ route('about-us') }}" class="hover:text-[#88A994] transition">About Us</a>
            </div>

            <!-- Account Actions -->
            <div class="flex items-center gap-3">

                @guest
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline text-sm font-semibold hover:text-[#88A994] transition">
                        Log in
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-5 py-2.5 rounded-full text-sm font-bold shadow-sm hover:shadow-md transition">
                        Sign Up
                    </a>
                @endguest

                @auth
                    <span class="hidden sm:inline text-sm font-medium text-[#496B59]">
                        Hi, {{ auth()->user()->name }}
                    </span>

                    <a href="{{ route('pets.create') }}"
                       class="hidden md:inline text-sm font-bold text-[#315C49] hover:text-[#88A994] transition">
                        Post a Pet
                    </a>

                    @can('access-admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden lg:inline text-sm font-bold text-[#315C49] hover:text-[#88A994] transition">
                            Admin Dashboard
                        </a>
                    @endcan

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-[#C9B8E8] hover:bg-[#B7A4DC] text-[#42345D] px-5 py-2.5 rounded-full text-sm font-bold shadow-sm transition">
                            Log out
                        </button>
                    </form>
                @endauth

            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="md:hidden flex justify-center gap-6 px-4 pb-4 text-xs font-semibold text-[#496B59]">
            <a href="{{ route('home') }}" class="hover:text-[#88A994]">Home</a>
            <a href="{{ route('pets.index') }}" class="hover:text-[#88A994]">Adopt</a>
            <a href="{{ route('pet-care') }}" class="hover:text-[#88A994]">Pet Care</a>
            <a href="{{ route('about-us') }}" class="hover:text-[#88A994]">About</a>
            @auth
                <a href="{{ route('pets.create') }}" class="hover:text-[#88A994]">Post a Pet</a>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">

        @if (session('success'))
            <div class="max-w-7xl mx-auto px-6 pt-5">
                <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-6 pt-5">
                <div class="bg-red-100 border border-red-200 text-red-800 p-4 rounded-2xl">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="mt-20 bg-[#315C49] text-white">
        <div class="max-w-7xl mx-auto px-6 py-12">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div>
                    <h2 class="text-3xl font-extrabold">
                        FurReal<span class="text-[#A8C5AE]">.</span>
                    </h2>

                    <p class="mt-3 text-sm text-green-100 leading-relaxed max-w-xs">
                        Every pet deserves a loving home. Find your perfect companion and give them a forever family.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-4">Explore</h3>

                    <div class="flex flex-col gap-3 text-sm text-green-100">
                        <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                        <a href="{{ route('pets.index') }}" class="hover:text-white transition">Find a Pet</a>
                        <a href="{{ route('pet-care') }}" class="hover:text-white transition">Pet Care</a>
                        <a href="{{ route('about-us') }}" class="hover:text-white transition">About Us</a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold mb-4">Our Message</h3>

                    <p class="text-sm text-green-100 leading-relaxed">
                        Adoption is more than finding a pet. It's giving an animal a second chance at a happy life.
                    </p>
                </div>

            </div>

            <div class="border-t border-white/20 mt-10 pt-6 text-center">
                <p class="text-xs text-green-100">
                    © {{ date('Y') }} FurReal. All rights reserved.
                </p>
            </div>

        </div>
    </footer>

</body>
</html>