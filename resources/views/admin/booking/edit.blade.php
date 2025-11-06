@extends('layouts.admin')

@section('title', 'Edit Status Booking')
@section('page-title', 'Edit Status Booking')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <!-- Booking Info -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Informasi Booking</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">Kode:</span>
                    <span class="font-medium text-gray-900">{{ $booking->code_booking }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Pelanggan:</span>
                    <span class="font-medium text-gray-900">{{ $booking->user->name }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Layanan:</span>
                    <span class="font-medium text-gray-900">{{ $booking->layanan->nama_layanan }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Tanggal:</span>
                    <span class="font-medium text-gray-900">{{ $booking->jadwal->tanggal_formatted }}</span>
                </div>
            </div>
        </div>
        
        <form action="{{ route('admin.booking.update', $booking) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Status Selection -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status Booking <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            required>
                        <option value="Dikonfirmasi" 
                            {{ old('status', $booking->status) == 'Dikonfirmasi' ? 'selected' : '' }}>
                            Dikonfirmasi
                        </option>
                        <option value="Diproses" 
                            {{ old('status', $booking->status) == 'Diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="Selesai" 
                            {{ old('status', $booking->status) == 'Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="Batal" 
                            {{ old('status', $booking->status) == 'Batal' ? 'selected' : '' }}>
                            Batal
                        </option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    
                    <!-- Status Descriptions -->
                    <div class="mt-3 space-y-2 text-sm text-gray-600">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                            <span><strong>Dikonfirmasi:</strong> Booking telah diterima dan menunggu proses</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                            <span><strong>Diproses:</strong> Kendaraan sedang dalam proses servis</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                            <span><strong>Selesai:</strong> Servis telah selesai</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                            <span><strong>Batal:</strong> Booking dibatalkan</span>
                        </div>
                    </div>
                </div>
                
                <!-- Current Status Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                        <span class="text-sm text-blue-700">
                            Status saat ini: 
                            <span class="font-semibold">{{ $booking->status }}</span>
                        </span>
                    </div>
                    @if(in_array($booking->status, ['Dikonfirmasi', 'Diproses']) && $booking->status != 'Batal')
                    <p class="text-xs text-blue-600 mt-1">
                        Jika membatalkan booking, kuota jadwal akan dikembalikan secara otomatis.
                    </p>
                    @endif
                </div>
                
                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.booking.show', $booking) }}" 
                       class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-700 transition-colors">
                        Perbarui Status
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection