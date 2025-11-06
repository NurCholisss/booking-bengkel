@extends('layouts.user')

@section('title', 'Riwayat Booking - Bengkel Maju Jaya')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Page Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Riwayat Booking</h1>
            <p class="text-lg text-gray-600">Lihat semua riwayat booking servis kendaraan Anda</p>
        </div>

        <!-- Booking Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-gray-800 mb-1">{{ $bookings->count() }}</div>
                <div class="text-sm text-gray-600">Total Booking</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-green-600 mb-1">
                    {{ $bookings->whereIn('status', ['Dikonfirmasi', 'Diproses'])->count() }}
                </div>
                <div class="text-sm text-gray-600">Aktif</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-blue-600 mb-1">
                    {{ $bookings->where('status', 'Selesai')->count() }}
                </div>
                <div class="text-sm text-gray-600">Selesai</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 text-center">
                <div class="text-2xl font-bold text-red-600 mb-1">
                    {{ $bookings->where('status', 'Batal')->count() }}
                </div>
                <div class="text-sm text-gray-600">Dibatalkan</div>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            @if($bookings->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Kode Booking
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Layanan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal Servis
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($bookings as $booking)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $booking->code_booking }}</div>
                                    <div class="text-xs text-gray-500">{{ $booking->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $booking->layanan->nama_layanan }}</div>
                                    <div class="text-sm text-gray-500">{{ $booking->layanan->harga_formatted }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $booking->jadwal->tanggal_formatted }}</div>
                                    <div class="text-xs text-gray-500">{{ $booking->jadwal->jam_mulai }} - {{ $booking->jadwal->jam_selesai }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $booking->status_color }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('user.booking.status', ['code' => $booking->code_booking]) }}" 
                                           class="text-green-600 hover:text-green-900 transition-colors"
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($booking->isActive())
                                        <form action="{{ route('user.booking.cancel', $booking) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-900 transition-colors"
                                                    title="Batalkan Booking">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <i class="fas fa-calendar-times text-gray-400 text-5xl mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-600 mb-2">Belum Ada Riwayat Booking</h3>
                    <p class="text-gray-500 mb-6">Anda belum pernah melakukan booking servis.</p>
                    <a href="{{ route('user.booking.create') }}" 
                       class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors font-medium">
                        <i class="fas fa-calendar-plus mr-2"></i>Booking Servis Pertama
                    </a>
                </div>
            @endif
        </div>

        <!-- Information Card -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">
                <i class="fas fa-question-circle mr-2"></i>Informasi
            </h3>
            <div class="text-sm text-blue-700 space-y-2">
                <p><strong>Status Dikonfirmasi:</strong> Booking telah diterima dan menunggu proses servis</p>
                <p><strong>Status Diproses:</strong> Kendaraan sedang dalam proses servis</p>
                <p><strong>Status Selesai:</strong> Servis telah selesai dan kendaraan siap diambil</p>
                <p><strong>Status Batal:</strong> Booking telah dibatalkan</p>
            </div>
        </div>
    </div>
</div>
@endsection