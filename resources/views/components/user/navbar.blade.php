<!-- Navigation Bar -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tools text-white text-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-bold text-gray-800">Bengkel Maju Jaya</span>
                    <p class="text-xs text-gray-500">Servis Profesional</p>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('user.home') }}" 
                   class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.home') ? 'text-green-600' : '' }}">
                    Home
                </a>
                <a href="{{ route('user.booking.create') }}" 
                   class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.booking.create') ? 'text-green-600' : '' }}">
                    Booking
                </a>
                <a href="{{ route('user.booking.status') }}" 
                   class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.booking.status') ? 'text-green-600' : '' }}">
                    Cek Status
                </a>
                
                @auth
                    <a href="{{ route('user.booking.riwayat') }}" 
                       class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.booking.riwayat') ? 'text-green-600' : '' }}">
                        Riwayat
                    </a>
                    
                    <!-- User Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-green-600 transition-colors">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 text-sm font-semibold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <div class="py-2">
                                <form action="{{ route('logout') }}" method="POST" class="border-t border-gray-100">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center">
                                        <i class="fas fa-sign-out-alt mr-2 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" 
                           class="text-gray-700 hover:text-green-600 font-medium transition-colors">
                            Login
                        </a>
                        <a href="{{ route('register') }}" 
                           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors font-medium">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobileMenuButton" class="md:hidden text-gray-600 hover:text-gray-900">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobileMenu" class="md:hidden hidden border-t border-gray-200 py-4">
            <div class="flex flex-col space-y-4">
                <a href="{{ route('user.home') }}" 
                   class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.home') ? 'text-green-600' : '' }}">
                    Home
                </a>
                <a href="{{ route('user.booking.create') }}" 
                   class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.booking.create') ? 'text-green-600' : '' }}">
                    Booking
                </a>
                <a href="{{ route('user.booking.status') }}" 
                   class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.booking.status') ? 'text-green-600' : '' }}">
                    Cek Status
                </a>
                
                @auth
                    <a href="{{ route('user.booking.riwayat') }}" 
                       class="text-gray-700 hover:text-green-600 font-medium transition-colors {{ request()->routeIs('user.booking.riwayat') ? 'text-green-600' : '' }}">
                        Riwayat
                    </a>
                    
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 text-sm font-semibold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full text-left text-gray-700 hover:text-green-600 font-medium transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-gray-200 pt-4 space-y-3">
                        <a href="{{ route('login') }}" 
                           class="block text-gray-700 hover:text-green-600 font-medium transition-colors">
                            Login
                        </a>
                        <a href="{{ route('register') }}" 
                           class="block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors font-medium text-center">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Menu Script -->
<script>
    document.getElementById('mobileMenuButton').addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('hidden');
    });
</script>