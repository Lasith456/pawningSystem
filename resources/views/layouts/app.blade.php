<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-100 dark:bg-gray-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'NsoftItSolutions') }}</title>

    <!-- Tailwind (CDN for dev only) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Alpine Collapse Plugin -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script src="//unpkg.com/alpinejs" defer></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.plugin(window.AlpineCollapse);   // FINAL CORRECT LINE
        });
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="h-full font-sans antialiased">

<div x-data="{
        sidebarOpen: false,
        sidebarHover: false,
        sidebarCollapsed: JSON.parse(localStorage.getItem('sidebarCollapsed')) || false,
        init() {
            this.$watch('sidebarCollapsed', value => localStorage.setItem('sidebarCollapsed', JSON.stringify(value)))
        }
    }"
    @keydown.window.escape="sidebarOpen = false">

@auth

    <!-- MOBILE SIDEBAR -->
    <div x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true" x-show="sidebarOpen">
        <div x-show="sidebarOpen" class="fixed inset-0 bg-gray-900/80" x-transition></div>
        <div class="fixed inset-0 flex">

            <div x-show="sidebarOpen"
                 class="relative mr-16 flex w-full max-w-xs flex-1 transition-transform"
                 x-transition:enter="duration-300 ease-out"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0">

                <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-gray-900 px-6 pb-4 no-scrollbar">
                    <div class="flex h-16 items-center">
                        <a href="/home" class="text-white font-bold text-lg">NSoft Pawning</a>
                    </div>

                    @include('layouts.navigation')
                </div>
            </div>
        </div>
    </div>

    <!-- DESKTOP SIDEBAR -->
    <div @mouseenter="sidebarHover = true"
         @mouseleave="sidebarHover = false"
         class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:flex-col transition-all duration-300"
         :class="{ 'lg:w-16': sidebarCollapsed && !sidebarHover, 'lg:w-72': !sidebarCollapsed || sidebarHover }">

        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-gray-900 px-4 pb-4 no-scrollbar">
            <div class="flex h-16 items-center justify-between">
                <a href="/home" class="text-white font-bold text-lg">
                    <span x-show="!sidebarCollapsed || sidebarHover">NSoft Pawning</span>
                    <span x-show="sidebarCollapsed && !sidebarHover">NP</span>
                </a>
            </div>

            @include('layouts.navigation')
        </div>

        <div class="border-t border-gray-700 p-2 bg-gray-900">
            <button @click="sidebarCollapsed = !sidebarCollapsed"
                    class="w-full flex items-center justify-center p-2 text-gray-400 hover:text-white hover:bg-gray-800 rounded-md transition">

                <svg x-show="!sidebarCollapsed" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>

                <svg x-show="sidebarCollapsed" x-cloak xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                </svg>

            </button>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="transition-all duration-300"
         :class="{ 'lg:pl-16': sidebarCollapsed && !sidebarHover, 'lg:pl-72': !sidebarCollapsed || sidebarHover }">

        <!-- TOP NAVBAR -->
        <div class="sticky top-0 z-40 flex h-12 items-center gap-x-4 border-b bg-white dark:bg-gray-800 px-4 shadow-sm">

            <button class="lg:hidden p-2 text-gray-700" @click="sidebarOpen = true">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="flex flex-1 justify-end">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2">
                        <img class="h-8 w-8 rounded-full"
                             src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"/>

                        <span class="hidden lg:block text-gray-700 dark:text-gray-200 font-semibold">
                            {{ Auth::user()->name }}
                        </span>

                        <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                    </button>

                    <div x-show="open" x-cloak x-transition @click.away="open = false"
                         class="absolute right-0 mt-2 w-36 rounded-md bg-white dark:bg-gray-800 shadow-lg">

                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                           class="block px-3 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                            Logout
                        </a>

                        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <main class="p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

@else
    <main class="min-h-screen flex items-center justify-center bg-gray-100">
        @yield('content')
    </main>
@endauth
</div>

<!-- AXIOS -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
</script>

</body>
</html>
