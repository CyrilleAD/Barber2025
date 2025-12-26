<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Barber Booking</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    @auth('admin')
    <nav class="bg-gray-800 text-white shadow-lg" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                            class="sm:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white mr-3">
                        <svg class="h-6 w-6" :class="{ 'hidden': mobileMenuOpen, 'block': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="h-6 w-6" :class="{ 'block': mobileMenuOpen, 'hidden': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">
                            Barber Admin
                        </a>
                    </div>

                    <!-- Desktop Navigation Links -->
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <a href="{{ route('admin.dashboard') }}"
                           class="border-transparent hover:border-gray-300 text-gray-300 hover:text-white inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'border-amber-500 text-white' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.calendar.index') }}"
                           class="border-transparent hover:border-gray-300 text-gray-300 hover:text-white inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('admin.calendar.*') ? 'border-amber-500 text-white' : '' }}">
                            Calendrier
                        </a>
                        <a href="{{ route('admin.availabilities.index') }}"
                           class="border-transparent hover:border-gray-300 text-gray-300 hover:text-white inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('admin.availabilities.*') ? 'border-amber-500 text-white' : '' }}">
                            Disponibilités
                        </a>
                        <a href="{{ route('admin.google-calendar.index') }}"
                           class="border-transparent hover:border-gray-300 text-gray-300 hover:text-white inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('admin.google-calendar.*') ? 'border-amber-500 text-white' : '' }}">
                            Google Calendar
                        </a>
                    </div>
                </div>

                <!-- User Menu (Desktop) -->
                <div class="hidden sm:flex items-center">
                    <span class="mr-4 text-sm text-gray-300">{{ auth('admin')->user()->username }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors">
                            Déconnexion
                        </button>
                    </form>
                </div>

                <!-- User Menu (Mobile) -->
                <div class="flex sm:hidden items-center">
                    <span class="text-xs text-gray-300 mr-2">{{ auth('admin')->user()->username }}</span>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="sm:hidden"
             x-cloak>
            <div class="pt-2 pb-3 space-y-1 bg-gray-700">
                <a href="{{ route('admin.dashboard') }}"
                   class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900 border-amber-500 text-white' : 'border-transparent text-gray-300 hover:bg-gray-600 hover:border-gray-300 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </div>
                </a>
                <a href="{{ route('admin.calendar.index') }}"
                   class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.calendar.*') ? 'bg-gray-900 border-amber-500 text-white' : 'border-transparent text-gray-300 hover:bg-gray-600 hover:border-gray-300 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Calendrier
                    </div>
                </a>
                <a href="{{ route('admin.availabilities.index') }}"
                   class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.availabilities.*') ? 'bg-gray-900 border-amber-500 text-white' : 'border-transparent text-gray-300 hover:bg-gray-600 hover:border-gray-300 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Disponibilités
                    </div>
                </a>
                <a href="{{ route('admin.google-calendar.index') }}"
                   class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.google-calendar.*') ? 'bg-gray-900 border-amber-500 text-white' : 'border-transparent text-gray-300 hover:bg-gray-600 hover:border-gray-300 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Google Calendar
                    </div>
                </a>
            </div>
            <!-- Mobile User Section -->
            <div class="pt-4 pb-3 border-t border-gray-700 bg-gray-700">
                <div class="flex items-center px-4 mb-3">
                    <div class="shrink-0">
                        <div class="h-10 w-10 rounded-full bg-amber-600 flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-white">{{ auth('admin')->user()->username }}</div>
                        <div class="text-sm font-medium text-gray-400">Administrateur</div>
                    </div>
                </div>
                <div class="px-2">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2 rounded-md text-base font-medium text-white bg-red-600 hover:bg-red-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Messages Flash -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- Page Content -->
    <main class="py-8">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
