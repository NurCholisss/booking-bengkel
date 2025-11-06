@extends('layouts.admin')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-white">Detail Booking</h1>
                    <p class="text-indigo-100">Kode: {{ $booking->code_booking }}</p>
                </div>
                <span class="px-3 py-1 bg-white bg-opacity-20 rounded-full text-white text-sm font-medium">
                    {{ $booking->status }}
                </span>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-6 space-y-6">
            <!-- Informasi Pelanggan -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Nama Lengkap</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Email</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->user->email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Telepon</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->user->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Alamat</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->user->address ?? '-' }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Informasi Booking -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Booking</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Layanan</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->layanan->nama_layanan }}</p>
                        <p class="text-xs text-gray-500">{{ $booking->layanan->deskripsi }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Harga</label>
                        <p class="mt-1 text-sm font-medium text-gray-900">{{ $booking->layanan->harga_formatted }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Estimasi Waktu</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->layanan->estimasi_formatted }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Tanggal Booking</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->created_at->format('d F Y H:i') }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Informasi Jadwal -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Jadwal</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Tanggal Servis</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->jadwal->tanggal_formatted }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Jam Servis</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->jadwal->jam_mulai }} - {{ $booking->jadwal->jam_selesai }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Mekanik</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $booking->jadwal->mekanik->user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Status Jadwal</label>
                        <p class="mt-1 text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $booking->jadwal->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $booking->jadwal->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.booking.index') }}" 
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Kembali
                </a>
                <a href="{{ route('admin.booking.edit', $booking) }}" 
                   class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-700 transition-colors">
                    Edit Status
                </a>
            </div>
        </div>
    </div>
</div>
@endsection