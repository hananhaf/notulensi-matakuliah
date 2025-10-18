<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Notulensi Perkuliahan')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        secondary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Custom CSS -->
    <style>
        .btn-primary {
            @apply bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5;
        }
        
        .btn-secondary {
            @apply bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 text-gray-800 font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5;
        }
        
        .btn-danger {
            @apply bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-medium py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5;
        }
        
        .btn-success {
            @apply bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5;
        }
        
        .card {
            @apply bg-white rounded-2xl shadow-lg hover:shadow-xl border border-gray-100 p-8 transition-all duration-300 transform hover:-translate-y-1;
        }
        
        .card-compact {
            @apply bg-white rounded-xl shadow-md hover:shadow-lg border border-gray-100 p-6 transition-all duration-300;
        }
        
        .form-input {
            @apply w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all duration-200;
        }
        
        .form-label {
            @apply block text-sm font-semibold text-gray-700 mb-3;
        }
        
        .stat-card {
            @apply bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-lg hover:shadow-xl border border-gray-100 p-6 transition-all duration-300 transform hover:-translate-y-1;
        }
        
        .nav-item {
            @apply group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200;
        }
        
        .nav-item-active {
            @apply bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg;
        }
        
        .nav-item-inactive {
            @apply text-gray-600 hover:bg-gray-100 hover:text-gray-900;
        }
        
        .page-header {
            @apply bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-2xl shadow-xl p-8 mb-8;
        }
        
        .floating-action {
            @apply fixed bottom-8 right-8 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white p-4 rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:scale-110 z-50;
        }
    </style>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="hidden md:flex md:w-80 md:flex-col">
            <div class="flex flex-col flex-grow pt-8 overflow-y-auto bg-gradient-to-br from-white via-blue-50 to-purple-50 border-r border-gray-200 shadow-xl">
                <!-- Logo -->
                <div class="flex items-center flex-shrink-0 px-8 mb-10">
                    <div class="flex items-center">
                        <div class="bg-white p-4 rounded-3xl shadow-2xl transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #073398;">
                            <i class="fas fa-graduation-cap text-2xl" style="color: #073398;"></i>
                        </div>
                        <div class="ml-5">
                            <h1 class="text-3xl font-bold" style="color: #073398;">Notulensi</h1>
                            <p class="text-sm text-gray-600 font-medium">Sistem Perkuliahan</p>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation -->
                <div class="flex-grow flex flex-col px-6">
                    <nav class="flex-1 space-y-5">
                        <a href="{{ route('dashboard') }}" 
                           class="nav-item {{ request()->routeIs('dashboard') ? 'nav-item-active' : 'nav-item-inactive' }}">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-white shadow-lg' : 'bg-blue-100 group-hover:bg-blue-200' }}">
                                    <i class="fas fa-home text-lg {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-blue-600' }}"></i>
                                </div>
                                <span class="font-semibold text-lg">Dashboard</span>
                            </div>
                        </a>
                        
                        <a href="{{ route('notulensi.index') }}" 
                           class="nav-item {{ request()->routeIs('notulensi.*') ? 'nav-item-active' : 'nav-item-inactive' }}">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4 transition-all duration-200 {{ request()->routeIs('notulensi.*') ? 'bg-white shadow-lg' : 'bg-purple-100 group-hover:bg-purple-200' }}">
                                    <i class="fas fa-sticky-note text-lg {{ request()->routeIs('notulensi.*') ? 'text-purple-600' : 'text-purple-600' }}"></i>
                                </div>
                                <span class="font-semibold text-lg">Notulensi</span>
                            </div>
                        </a>
                        
                        <a href="{{ route('mata-kuliah.index') }}" 
                           class="nav-item {{ request()->routeIs('mata-kuliah.*') ? 'nav-item-active' : 'nav-item-inactive' }}">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4 transition-all duration-200 {{ request()->routeIs('mata-kuliah.*') ? 'bg-white shadow-lg' : 'bg-green-100 group-hover:bg-green-200' }}">
                                    <i class="fas fa-book text-lg {{ request()->routeIs('mata-kuliah.*') ? 'text-green-600' : 'text-green-600' }}"></i>
                                </div>
                                <span class="font-semibold text-lg">Mata Kuliah</span>
                            </div>
                        </a>
                        
                        <a href="{{ route('jadwal.index') }}" 
                           class="nav-item {{ request()->routeIs('jadwal.*') ? 'nav-item-active' : 'nav-item-inactive' }}">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4 transition-all duration-200 {{ request()->routeIs('jadwal.*') ? 'bg-white shadow-lg' : 'bg-orange-100 group-hover:bg-orange-200' }}">
                                    <i class="fas fa-calendar-alt text-lg {{ request()->routeIs('jadwal.*') ? 'text-orange-600' : 'text-orange-600' }}"></i>
                                </div>
                                <span class="font-semibold text-lg">Jadwal</span>
                            </div>
                        </a>
                        
                        <a href="{{ route('tugas.index') }}" 
                           class="nav-item {{ request()->routeIs('tugas.*') ? 'nav-item-active' : 'nav-item-inactive' }}">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4 transition-all duration-200 {{ request()->routeIs('tugas.*') ? 'bg-white shadow-lg' : 'bg-red-100 group-hover:bg-red-200' }}">
                                    <i class="fas fa-tasks text-lg {{ request()->routeIs('tugas.*') ? 'text-red-600' : 'text-red-600' }}"></i>
                                </div>
                                <span class="font-semibold text-lg">Tugas</span>
                            </div>
                        </a>
                        
                        <a href="{{ route('pedoman-jam') }}" 
                           class="nav-item {{ request()->routeIs('pedoman-jam') ? 'nav-item-active' : 'nav-item-inactive' }}">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mr-4 transition-all duration-200 {{ request()->routeIs('pedoman-jam') ? 'bg-white shadow-lg' : 'bg-indigo-100 group-hover:bg-indigo-200' }}">
                                    <i class="fas fa-clock text-lg {{ request()->routeIs('pedoman-jam') ? 'text-indigo-600' : 'text-indigo-600' }}"></i>
                                </div>
                                <span class="font-semibold text-lg">Pedoman Jam</span>
                            </div>
                        </a>
                    </nav>
                </div>
                
                <!-- Quick Stats -->
                <div class="px-6 py-4 mb-6">
                    <div class="bg-white rounded-2xl p-4 shadow-lg border border-gray-100">
                        <h3 class="text-sm font-bold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-chart-line mr-2 text-blue-600"></i>
                            Statistik Hari Ini
                        </h3>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="text-center">
                                <div class="text-lg font-bold text-blue-600">{{ now()->setTimezone('Asia/Jakarta')->format('d') }}</div>
                                <div class="text-xs text-gray-500">Tanggal</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg font-bold text-purple-600">{{ now()->setTimezone('Asia/Jakarta')->format('H:i') }}</div>
                                <div class="text-xs text-gray-500">Waktu (WIB)</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="px-6 py-6 border-t border-gray-200">
                    <div class="text-center">
                        <p class="text-xs text-gray-500">© 2025 Sistem Notulensi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile menu button -->
        <div class="md:hidden fixed top-4 left-4 z-50">
            <button type="button" class="mobile-menu-button bg-gradient-to-r from-blue-600 to-purple-600 inline-flex items-center justify-center p-3 rounded-xl text-white hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white shadow-lg" aria-controls="mobile-menu" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <i class="fas fa-bars text-lg"></i>
            </button>
        </div>

        <!-- Mobile menu overlay -->
        <div class="md:hidden fixed inset-0 z-40 hidden" id="mobile-menu-overlay">
            <div class="absolute inset-0 bg-black bg-opacity-50" onclick="closeMobileMenu()"></div>
        </div>

        <!-- Mobile menu -->
        <div class="md:hidden fixed inset-y-0 left-0 z-50 w-80 max-w-sm hidden" id="mobile-menu">
            <div class="h-full bg-gradient-to-br from-white via-blue-50 to-purple-50 shadow-xl">
                <!-- Mobile Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="bg-white p-3 rounded-2xl shadow-lg mr-3 border-2" style="border-color: #073398;">
                            <i class="fas fa-graduation-cap text-lg" style="color: #073398;"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold" style="color: #073398;">Notulensi</h1>
                            <p class="text-xs text-gray-600">Sistem Perkuliahan</p>
                        </div>
                    </div>
                    <button onclick="closeMobileMenu()" class="p-2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <!-- Mobile Navigation -->
                <div class="p-4 space-y-4">
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center px-4 py-3 rounded-xl text-base font-semibold {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-700' }}"
                       onclick="closeMobileMenu()">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('dashboard') ? 'bg-white bg-opacity-20' : 'bg-blue-100' }}">
                            <i class="fas fa-home text-sm {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-600' }}"></i>
                        </div>
                        Dashboard
                    </a>
                    
                    <a href="{{ route('notulensi.index') }}" 
                       class="flex items-center px-4 py-3 rounded-xl text-base font-semibold {{ request()->routeIs('notulensi.*') ? 'bg-gradient-to-r from-purple-600 to-purple-700 text-white shadow-lg' : 'text-gray-700 hover:bg-purple-100 hover:text-purple-700' }}"
                       onclick="closeMobileMenu()">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('notulensi.*') ? 'bg-white bg-opacity-20' : 'bg-purple-100' }}">
                            <i class="fas fa-sticky-note text-sm {{ request()->routeIs('notulensi.*') ? 'text-white' : 'text-purple-600' }}"></i>
                        </div>
                        Notulensi
                    </a>
                    
                    <a href="{{ route('mata-kuliah.index') }}" 
                       class="flex items-center px-4 py-3 rounded-xl text-base font-semibold {{ request()->routeIs('mata-kuliah.*') ? 'bg-gradient-to-r from-green-600 to-green-700 text-white shadow-lg' : 'text-gray-700 hover:bg-green-100 hover:text-green-700' }}"
                       onclick="closeMobileMenu()">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('mata-kuliah.*') ? 'bg-white bg-opacity-20' : 'bg-green-100' }}">
                            <i class="fas fa-book text-sm {{ request()->routeIs('mata-kuliah.*') ? 'text-white' : 'text-green-600' }}"></i>
                        </div>
                        Mata Kuliah
                    </a>
                    
                    <a href="{{ route('jadwal.index') }}" 
                       class="flex items-center px-4 py-3 rounded-xl text-base font-semibold {{ request()->routeIs('jadwal.*') ? 'bg-gradient-to-r from-orange-600 to-orange-700 text-white shadow-lg' : 'text-gray-700 hover:bg-orange-100 hover:text-orange-700' }}"
                       onclick="closeMobileMenu()">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('jadwal.*') ? 'bg-white bg-opacity-20' : 'bg-orange-100' }}">
                            <i class="fas fa-calendar-alt text-sm {{ request()->routeIs('jadwal.*') ? 'text-white' : 'text-orange-600' }}"></i>
                        </div>
                        Jadwal
                    </a>
                    
                    <a href="{{ route('tugas.index') }}" 
                       class="flex items-center px-4 py-3 rounded-xl text-base font-semibold {{ request()->routeIs('tugas.*') ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg' : 'text-gray-700 hover:bg-red-100 hover:text-red-700' }}"
                       onclick="closeMobileMenu()">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('tugas.*') ? 'bg-white bg-opacity-20' : 'bg-red-100' }}">
                            <i class="fas fa-tasks text-sm {{ request()->routeIs('tugas.*') ? 'text-white' : 'text-red-600' }}"></i>
                        </div>
                        Tugas
                    </a>
                    
                    <a href="{{ route('pedoman-jam') }}" 
                       class="flex items-center px-4 py-3 rounded-xl text-base font-semibold {{ request()->routeIs('pedoman-jam') ? 'bg-gradient-to-r from-indigo-600 to-indigo-700 text-white shadow-lg' : 'text-gray-700 hover:bg-indigo-100 hover:text-indigo-700' }}"
                       onclick="closeMobileMenu()">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('pedoman-jam') ? 'bg-white bg-opacity-20' : 'bg-indigo-100' }}">
                            <i class="fas fa-clock text-sm {{ request()->routeIs('pedoman-jam') ? 'text-white' : 'text-indigo-600' }}"></i>
                        </div>
                        Pedoman Jam
                    </a>
                </div>

                <!-- Mobile Footer -->
                <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
                    <div class="text-center">
                        <p class="text-xs text-gray-500">© 2025 Sistem Notulensi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex flex-col w-0 flex-1 overflow-hidden">
            <!-- Top bar -->
            <div class="relative z-10 flex-shrink-0 flex h-16 md:h-20 bg-white shadow-lg border-b border-gray-200">
                <div class="flex-1 px-4 md:px-6 flex justify-between items-center">
                    <!-- Mobile: Show only search -->
                    <div class="flex-1 flex items-center md:hidden">
                        <div class="w-full">
                            <div class="relative w-full text-gray-400 focus-within:text-gray-600">
                                <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none pl-3">
                                    <i class="fas fa-search text-sm"></i>
                                </div>
                                <input class="block w-full h-10 pl-10 pr-3 py-2 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all duration-200 text-sm" 
                                       placeholder="Cari..." type="search">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Desktop: Full search -->
                    <div class="flex-1 flex items-center hidden md:flex">
                        <div class="w-full flex md:ml-0">
                            <div class="relative w-full max-w-md text-gray-400 focus-within:text-gray-600">
                                <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none pl-4">
                                    <i class="fas fa-search text-lg"></i>
                                </div>
                                <input class="block w-full h-12 pl-12 pr-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all duration-200" 
                                       placeholder="Cari mata kuliah, jadwal, atau notulensi..." type="search">
                            </div>
                        </div>
                    </div>
                    
                    <!-- User info -->
                    <div class="flex items-center space-x-2 md:space-x-4">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-3 py-1.5 md:px-4 md:py-2 rounded-lg md:rounded-xl shadow-md">
                            <i class="fas fa-user mr-1 md:mr-2 text-sm md:text-base"></i>
                            <span class="font-semibold text-sm md:text-base">Student</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none bg-gradient-to-br from-gray-50 to-blue-50">
                <div class="py-4 md:py-8">
                    <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">
                        <!-- Flash Messages -->
                        @if(session('success'))
                            <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border border-green-200 text-green-800 px-6 py-4 rounded-xl shadow-md relative" role="alert">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle mr-3 text-green-600"></i>
                                    <span class="font-semibold">{{ session('success') }}</span>
                                </div>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border border-red-200 text-red-800 px-6 py-4 rounded-xl shadow-md relative" role="alert">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle mr-3 text-red-600"></i>
                                    <span class="font-semibold">{{ session('error') }}</span>
                                </div>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Mobile menu functions
        function openMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
            
            if (mobileMenu && mobileMenuOverlay) {
                mobileMenu.classList.remove('hidden');
                mobileMenuOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }
        
        function closeMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
            
            if (mobileMenu && mobileMenuOverlay) {
                mobileMenu.classList.add('hidden');
                mobileMenuOverlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }
        
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.querySelector('.mobile-menu-button');
            
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', function() {
                    const mobileMenu = document.getElementById('mobile-menu');
                    if (mobileMenu.classList.contains('hidden')) {
                        openMobileMenu();
                    } else {
                        closeMobileMenu();
                    }
                });
            }
            
            // Close menu on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeMobileMenu();
                }
            });
        });
    </script>
</body>
</html>
