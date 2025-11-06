@extends('layouts.user')

@section('title', 'Bengkel Maju Jaya - Servis Kendaraan Profesional')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Hero Content -->
            <div class="text-center lg:text-left">
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-800 mb-6">
                    Servis Kendaraan Anda dengan 
                    <span class="text-green-600">Profesional</span>
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    Bengkel Maju Jaya menyediakan layanan servis kendaraan berkualitas dengan mekanik berpengalaman. 
                    Booking online mudah dan cepat tanpa perlu antri.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    @auth
                        <a href="{{ route('user.booking.create') }}" 
                           class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition-colors font-semibold text-lg shadow-lg">
                            <i class="fas fa-calendar-plus mr-2"></i>Booking Sekarang
                        </a>
                    @else
                        <a href="{{ route('register') }}" 
                           class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition-colors font-semibold text-lg shadow-lg">
                            <i class="fas fa-user-plus mr-2"></i>Daftar & Booking
                        </a>
                    @endauth
                    <a href="{{ route('user.booking.status') }}" 
                       class="border border-green-600 text-green-600 px-8 py-3 rounded-lg hover:bg-green-50 transition-colors font-semibold text-lg">
                        <i class="fas fa-search mr-2"></i>Cek Status Booking
                    </a>
                </div>
            </div>
            
            <!-- Hero Image -->
            <div class="flex justify-center">
                <div class="relative">
                    <div class="w-80 h-80 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-car text-green-400 text-8xl"></i>
                    </div>
                    <div class="absolute -bottom-4 -right-4 bg-white rounded-xl shadow-lg p-4 border border-gray-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">100% Puas</p>
                                <p class="text-sm text-gray-600">Pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Mengapa Memilih Kami?</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Layanan terbaik untuk kendaraan Anda dengan berbagai keunggulan
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1: Professional Mechanics -->
            <div class="feature-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center hover:shadow-lg">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-cog text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Mekanik Profesional</h3>
                <p class="text-gray-600">
                    Tim mekanik berpengalaman dan bersertifikat siap memberikan servis terbaik untuk kendaraan Anda.
                </p>
            </div>
            
            <!-- Feature 2: Online Booking -->
            <div class="feature-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center hover:shadow-lg">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Booking Online</h3>
                <p class="text-gray-600">
                    Booking servis kapan saja dan di mana saja melalui website. Tidak perlu antri di tempat.
                </p>
            </div>
            
            <!-- Feature 3: Complete Services -->
            <div class="feature-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center hover:shadow-lg">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-concierge-bell text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Layanan Lengkap</h3>
                <p class="text-gray-600">
                    Dari servis ringan hingga berat, kami menyediakan berbagai layanan untuk semua jenis kendaraan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Layanan Kami</h2>
            <p class="text-lg text-gray-600">Berbagai jenis servis untuk kebutuhan kendaraan Anda</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($layanans as $layanan)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $layanan->nama_layanan }}</h3>
                    <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-sm font-medium">
                        {{ $layanan->harga_formatted }}
                    </span>
                </div>
                <p class="text-gray-600 text-sm mb-4">{{ $layanan->deskripsi }}</p>
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span><i class="fas fa-clock mr-1"></i> {{ $layanan->estimasi_formatted }}</span>
                    @auth
                        <a href="{{ route('user.booking.create') }}" 
                           class="text-green-600 hover:text-green-700 font-medium">
                            Booking <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" 
                           class="text-green-600 hover:text-green-700 font-medium">
                            Daftar <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-8">
            @auth
                <a href="{{ route('user.booking.create') }}" 
                   class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                    Lihat Semua Layanan dan Booking
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            @else
                <a href="{{ route('register') }}" 
                   class="inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                    Daftar untuk Booking Layanan
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            @endauth
        </div>
    </div>
</section>
@endsection