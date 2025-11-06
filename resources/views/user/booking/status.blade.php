@extends('layouts.user')

@section('title', 'Cek Status Booking - Bengkel Maju Jaya')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Cek Status Booking</h1>
            <p class="text-lg text-gray-600">Masukkan kode booking untuk melihat status servis kendaraan Anda</p>
        </div>

        <!-- Search Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <form action="{{ route('user.booking.status') }}" method="GET">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            Kode Booking <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="code" id="code" 
                               value="{{ request('code') }}"
                               placeholder="Contoh: BK-20241201-ABC123"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                               required>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full sm:w-auto bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors font-medium">
                            <i class="fas fa-search mr-2"></i>Cek Status
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Booking Status Result -->
        @if(request('code'))
            @if($booking)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Status Header -->
                    <div class="bg-gradient-to-r from-green-600 to-blue-600 px-6 py-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-xl font-bold text-white">Status Booking</h2>
                                <p class="text-green-100">Kode: {{ $booking->code_booking }}</p>
                            </div>
                            <span class="mt-2 sm:mt-0 px-3 py-1 bg-white bg-opacity-20 rounded-full text-white text-sm font-medium">
                                {{ $booking->status }}
                            </span>
                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="p-6 space-y-6">
                        <!-- Status Timeline -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Progress Servis</h3>
                            <div class="flex items-center justify-between relative">
                                <!-- Timeline Steps -->
                                <div class="flex flex-col items-center relative z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                                        {{ $booking->status == 'Dikonfirmasi' || $booking->status == 'Diproses' || $booking->status == 'Selesai' 
                                            ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-500' }}">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <span class="text-xs mt-1 text-gray-600">Dikonfirmasi</span>
                                </div>
                                
                                <div class="flex flex-col items-center relative z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                                        {{ $booking->status == 'Diproses' || $booking->status == 'Selesai' 
                                            ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-500' }}">
                                        <i class="fas fa-cog"></i>
                                    </div>
                                    <span class="text-xs mt-1 text-gray-600">Diproses</span>
                                </div>
                                
                                <div class="flex flex-col items-center relative z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                                        {{ $booking->status == 'Selesai' 
                                            ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-500' }}">
                                        <i class="fas fa-flag-checkered"></i>
                                    </div>
                                    <span class="text-xs mt-1 text-gray-600">Selesai</span>
                                </div>
                                
                                <!-- Timeline Line -->
                                <div class="absolute top-5 left-10 right-10 h-0.5 bg-gray-300 z-0">
                                    <div class="h-0.5 bg-green-500 transition-all duration-500"
                                         style="width: 
                                         {{ $booking->status == 'Dikonfirmasi' ? '0%' : 
                                            ($booking->status == 'Diproses' ? '50%' : '100%') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Booking Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Layanan Info -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-800 mb-3">Informasi Layanan</h4>
                                <div class="space-y-2 text-sm">
                                    <p><strong>Jenis Layanan:</strong> {{ $booking->layanan->nama_layanan }}</p>
                                    <p><strong>Harga:</strong> {{ $booking->layanan->harga_formatted }}</p>
                                    <p><strong>Estimasi:</strong> {{ $booking->layanan->estimasi_formatted }}</p>
                                </div>
                            </div>

                            <!-- Jadwal Info -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-800 mb-3">Informasi Jadwal</h4>
                                <div class="space-y-2 text-sm">
                                    <p><strong>Tanggal:</strong> {{ $booking->jadwal->tanggal_formatted }}</p>
                                    <p><strong>Jam:</strong> {{ $booking->jadwal->jam_mulai }} - {{ $booking->jadwal->jam_selesai }}</p>
                                    <p><strong>Mekanik:</strong> {{ $booking->jadwal->mekanik->user->name }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        @if($booking->isActive() && $booking->user_id === Auth::id())
                        <div class="flex justify-center pt-4 border-t border-gray-200">
                            <form action="{{ route('user.booking.cancel', $booking) }}" method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">
                                @csrf
                                <button type="submit" 
                                        class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors font-medium">
                                    <i class="fas fa-times mr-2"></i>Batalkan Booking
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Not Found Message -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2">Booking Tidak Ditemukan</h3>
                    <p class="text-yellow-700">
                        Kode booking <strong>"{{ request('code') }}"</strong> tidak ditemukan. 
                        Pastikan kode booking yang dimasukkan sudah benar.
                    </p>
                </div>
            @endif
        @else
            <!-- Instruction -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                <i class="fas fa-info-circle text-blue-500 text-4xl mb-4"></i>
                <h3 class="text-lg font-semibold text-blue-800 mb-2">Cara Cek Status Booking</h3>
                <p class="text-blue-700">
                    Masukkan kode booking yang Anda terima setelah melakukan booking servis. 
                    Kode booking biasanya dikirim melalui email atau SMS.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection