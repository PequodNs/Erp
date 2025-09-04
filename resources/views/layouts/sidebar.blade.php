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
                        <a href="indexHR" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Home
                        </a>
                        
                        <!-- Añade más elementos de menú aquí -->
                        <a href="{{ route('create_employee') }}" class="flex items-center p-2 text-gray-300 hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Create an Employee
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