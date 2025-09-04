<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ config('app.name', 'MyApp') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gradient-to-b from-gray-900 to-black text-gray-100 font-sans antialiased">

    <x-banner />

    <div class="min-h-screen flex flex-col">
        @livewire('navigation-menu')

        <!-- Contenedor principal con sidebar y contenido -->
        <div class="flex flex-1">
            <!-- Sidebar -->
            <div class="w-64 bg-gray-800 shadow-lg flex flex-col hidden md:flex">
                <!-- Encabezado Sidebar -->
                <div class="p-4 border-b border-gray-700">
                    <div class="text-xl font-bold text-white">
                        <span class="text-blue-400">ERP</span>
                    </div>
                </div>

                <!-- Menú Sidebar -->
                <div class="flex-1 overflow-y-auto">
                    <nav class="p-4 space-y-1">
                        <a href="{{ route('indexHR') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Home
                        </a>
                        
                        <!-- Añade más elementos de menú aquí -->
                        

                        <a href="{{ route('settlements.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Finiquitos
                        </a>

                        <a href="{{ route('trainings.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Manejar Cursos
                        </a>

                        <a href="{{ route('benefits.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Beneficios
                        </a>

                        <a href="{{ route('liquidations.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Liquidaciones
                        </a>

                        <a href="{{ route('contracts.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Contratos
                        </a>

                        <a href="{{ route('communications.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Comunicaciones
                        </a>

                        <a href="{{ route('annexes.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Anexos
                        </a>

                        <a href="{{ route('income_informations.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Informaciones
                        </a>

                        <a href="{{ route('employee_benefits.index') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Beneficio empleados
                        </a>

                    </nav>
                </div>

                <!-- Pie de Sidebar -->
                <div class="p-4 border-t border-gray-700">
                    <div class="flex items-center">
                        <img class="w-8 h-8 rounded-full mr-3" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'U') }}&background=random" alt="Usuario">
                        <div>
                            <div class="text-sm font-medium text-white">{{ auth()->user()->name ?? 'Usuario' }}</div>
                            <div class="text-xs text-gray-400">{{ auth()->user()->role ?? 'Rol' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenido principal -->
            <div class="flex-1 flex flex-col">
                @if (isset($header))
                    <header class="bg-gray-800 shadow text-white sticky top-0 z-40">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="flex-grow px-4 py-8">
                    <div class="max-w-7xl mx-auto">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>

        <footer class="bg-gray-800 text-center text-sm py-4 text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name') }} — All rights reserved.
        </footer>
    </div>

    @stack('modals')
    @livewireScripts
</body>
</html>