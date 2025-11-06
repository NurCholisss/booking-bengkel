<aside id="sidebar" class="bg-gradient-to-b from-indigo-900 to-gray-900 text-white w-64 fixed inset-y-0 left-0 z-50 sidebar-transition transform lg:translate-x-0 -translate-x-full">
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-indigo-700">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                    <i class="fas fa-tools text-indigo-600 text-sm"></i>
                </div>
                <span class="text-xl font-bold">Bengkel MJ</span>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800' : '' }}">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>
            
            <!-- Mekanik -->
            <a href="{{ route('admin.mekanik.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition-colors {{ request()->routeIs('admin.mekanik.*') ? 'bg-indigo-800' : '' }}">
                <i class="fas fa-user-cog w-5"></i>
                <span>Mekanik</span>
            </a>
            
            <!-- Layanan -->
            <a href="{{ route('admin.layanan.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition-colors {{ request()->routeIs('admin.layanan.*') ? 'bg-indigo-800' : '' }}">
                <i class="fas fa-concierge-bell w-5"></i>
                <span>Layanan</span>
            </a>
            
            <!-- Jadwal -->
            <a href="{{ route('admin.jadwal.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition-colors {{ request()->routeIs('admin.jadwal.*') ? 'bg-indigo-800' : '' }}">
                <i class="fas fa-calendar-alt w-5"></i>
                <span>Jadwal</span>
            </a>
            
            <!-- Booking -->
            <a href="{{ route('admin.booking.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition-colors {{ request()->routeIs('admin.booking.*') ? 'bg-indigo-800' : '' }}">
                <i class="fas fa-clipboard-list w-5"></i>
                <span>Booking</span>
            </a>
        </nav>
        
        <!-- Logout -->
        <div class="p-4 border-t border-indigo-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition-colors w-full text-left">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>