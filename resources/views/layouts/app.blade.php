<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ open: false, darkMode: localStorage.getItem('theme') === 'dark' }"
      x-init="$watch('darkMode', value => {
        if (value) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
      })" x-cloak>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PPDB Santri') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

<!-- Navbar -->
<nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="text-xl font-bold text-green-700 dark:text-green-400">PPDB Santri</a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-6">
            <a href="{{ url('/') }}" class="nav-link hover:text-green-700">Beranda</a>
            <a href="{{ url('/#tentang') }}" class="nav-link hover:text-green-700">Tentang</a>
<a href="{{ url('/#alur') }}" class="nav-link hover:text-green-700">Alur Pendaftaran</a>

            <a href="{{ route('user.pengumuman') }}" class="nav-link hover:text-green-700">Pengumuman</a>

            @auth
                <span>Halo, <strong>{{ auth()->user()->name }}</strong></span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="ml-3 bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="text-yellow-500 hover:text-yellow-600">Login</a>
                <a href="{{ route('register') }}" class="ml-3 bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                    Register
                </a>
            @endguest

            <!-- Dark Mode Toggle -->
            <button @click="darkMode = !darkMode" class="ml-4 p-2 rounded-full bg-gray-200 dark:bg-gray-700">
                <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-12.66l-.71.71m-12.02 0l-.71-.71M21 12h-1M4 12H3m16.66 4.66l-.71-.71m-12.02 0l-.71.71M12 5a7 7 0 100 14a7 7 0 000-14z"/>
                </svg>
                <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden flex items-center space-x-3">
            <!-- Dark Mode Toggle -->
            <button @click="darkMode = !darkMode" class="p-2 rounded-full bg-gray-200 dark:bg-gray-700">
                <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-12.66l-.71.71m-12.02 0l-.71-.71M21 12h-1M4 12H3m16.66 4.66l-.71-.71m-12.02 0l-.71.71M12 5a7 7 0 100 14a7 7 0 000-14z"/>
                </svg>
                <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
            </button>

            <!-- Hamburger Menu -->
            <button @click="open = !open" class="relative w-8 h-8 flex flex-col justify-between items-center">
                <span :class="{'rotate-45 translate-y-3': open}" class="block w-8 h-1 bg-gray-800 dark:bg-gray-200 rounded transition-transform duration-300"></span>
                <span :class="{'opacity-0': open}" class="block w-8 h-1 bg-gray-800 dark:bg-gray-200 rounded transition-opacity duration-300"></span>
                <span :class="{'-rotate-45 -translate-y-3': open}" class="block w-8 h-1 bg-gray-800 dark:bg-gray-200 rounded transition-transform duration-300"></span>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown -->
    <div x-show="open" class="md:hidden bg-white dark:bg-gray-800 shadow-lg px-6 py-4 space-y-4">
        <a href="{{ url('/') }}" class="block hover:text-yellow-500">Beranda</a>
        <a href="#tentang" class="block hover:text-yellow-500">Tentang</a>
        <a href="#alur" class="block hover:text-yellow-500">Alur Pendaftaran</a>

        @auth
            <span>Halo, <strong>{{ auth()->user()->name }}</strong></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block mt-3 bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="block text-yellow-500 hover:text-yellow-600">Login</a>
            <a href="{{ route('register') }}" class="block mt-3 bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                Register
            </a>
        @endguest
    </div>
</nav>

<!-- Page Content -->
<main class="pt-20">
    @yield('content')
</main>

<!-- ✅ Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".mySwiper", {
        loop: true,
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        autoplay: { delay: 5000 },
    });
</script>

<!-- ✅ AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

<!-- ✅ Chart.js (harus di sini agar bisa dipakai di dashboard) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



</body>
</html>
