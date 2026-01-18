<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Platform</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        .nav-link-hover {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link-hover::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #38bdf8, #0ea5e9);
            transition: width 0.3s ease;
        }
        
        .nav-link-hover:hover::after {
            width: 100%;
        }
        
        .badge-pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .dropdown-fade {
            animation: fadeIn 0.2s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

    <!-- HEADER -->
    <header class="bg-gradient-to-r from-sky-900 via-sky-950 to-blue-950 text-white py-4 header-shadow sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center">
                
                <!-- Logo Section -->
                <div class="flex items-center space-x-3">
                    <div class="bg-white/10 backdrop-blur-sm p-2 rounded-lg">
                        <i class="bi bi-building text-3xl text-sky-300"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight">Makazi</h1>
                        <p class="text-xs text-sky-200 hidden sm:block">Find Your Dream Home</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex space-x-1 items-center">
                    @guest
                        <a href="{{ route('show.login') }}" 
                           class="nav-link-hover px-4 py-2 rounded-lg hover:bg-white/10 transition-all flex items-center space-x-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Login</span>
                        </a>
                        <a href="{{ route('show.register') }}" 
                           class="px-4 py-2 bg-sky-500 hover:bg-sky-600 rounded-lg transition-all font-medium shadow-lg hover:shadow-xl flex items-center space-x-2">
                            <i class="bi bi-person-plus"></i>
                            <span>Register</span>
                        </a>
                    @endguest

                    @auth
                        <!-- Dashboard Link -->
                        <a href="{{ route('dashboard') }}" 
                           class="nav-link-hover px-4 py-2 rounded-lg hover:bg-white/10 transition-all flex items-center space-x-2">
                            <i class="bi bi-speedometer2"></i>
                            <span class="hidden md:inline">Dashboard</span>
                        </a>
                        
                        <!-- Browse Properties -->
                        <a href="{{ route('properties.index') }}" 
                           class="nav-link-hover px-4 py-2 rounded-lg hover:bg-white/10 transition-all flex items-center space-x-2">
                            <i class="bi bi-search"></i>
                            <span class="hidden md:inline">Browse</span>
                        </a>
                        
                        <!-- Visit Requests (For Property Owners) -->
                        <a href="{{ route('visits.index') }}" 
                           class="nav-link-hover px-4 py-2 rounded-lg hover:bg-white/10 transition-all flex items-center space-x-2 relative">
                            <i class="bi bi-calendar-check"></i>
                            <span class="hidden md:inline">Requests</span>
                            @php
                                $pendingVisitCount = \App\Models\Visit::whereHas('property', function($query) {
                                    $query->where('owner_id', auth()->id());
                                })->where('status', 'PENDING')->count();
                            @endphp
                            @if($pendingVisitCount > 0)
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center badge-pulse shadow-lg">
                                    {{ $pendingVisitCount }}
                                </span>
                            @endif
                        </a>
                        
                        <!-- My Visits (For Buyers) -->
                        <a href="{{ route('visits.myVisits') }}" 
                           class="nav-link-hover px-4 py-2 rounded-lg hover:bg-white/10 transition-all flex items-center space-x-2">
                            <i class="bi bi-calendar3"></i>
                            <span class="hidden md:inline">My Visits</span>
                        </a>
                        
                        <!-- Profile Dropdown -->
                        <div class="relative ml-2" id="profileDropdown">
                            <button onclick="toggleDropdown()" 
                                    class="flex items-center space-x-2 px-4 py-2 rounded-lg hover:bg-white/10 transition-all">
                                <div class="bg-sky-500 rounded-full h-8 w-8 flex items-center justify-center font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden lg:inline font-medium">{{ auth()->user()->name }}</span>
                                <i class="bi bi-chevron-down text-sm"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div id="dropdownMenu" 
                                 class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl py-2 z-50 dropdown-fade border border-gray-200">
                                
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                
                                <a href="{{ route('profile.show') }}" 
                                   class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-sky-50 transition-all">
                                    <i class="bi bi-person-circle text-sky-600"></i>
                                    <span class="font-medium">My Profile</span>
                                </a>
                                
                                <a href="{{ route('profile.edit') }}" 
                                   class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-sky-50 transition-all">
                                    <i class="bi bi-gear text-sky-600"></i>
                                    <span class="font-medium">Settings</span>
                                </a>
                                
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" 
                                       class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-purple-50 transition-all">
                                        <i class="bi bi-shield-lock text-purple-600"></i>
                                        <span class="font-medium">Admin Panel</span>
                                    </a>
                                @endif
                                
                                <hr class="my-2 border-gray-200">
                                
                                <form action="{{ route('logout') }}" method="POST" class="block">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center space-x-3 w-full px-4 py-3 text-red-600 hover:bg-red-50 transition-all">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span class="font-medium">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                </nav>

            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container mx-auto mt-8 px-4">
        @yield('content')
    </main>

    <!-- FOOTER: Stack Scripts Here -->
    @stack('scripts')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Dropdown Toggle Script -->
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('dropdownMenu');
            dropdown.classList.toggle('hidden');
        }
        
        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('profileDropdown');
            const menu = document.getElementById('dropdownMenu');
            
            if (!dropdown.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
        
        // Prevent dropdown from closing when clicking inside it
        document.getElementById('dropdownMenu')?.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    </script>
</body>
</html>