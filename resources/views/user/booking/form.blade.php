@extends('layouts.user')

@section('title', 'Booking Servis - Bengkel Maju Jaya')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Page Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Booking Servis Kendaraan</h1>
            <p class="text-lg text-gray-600">Pilih jadwal dan layanan yang sesuai dengan kebutuhan Anda</p>
        </div>

        <!-- Booking Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form action="{{ route('user.booking.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column - Layanan Selection -->
                    <div class="space-y-6">
                        <h2 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-3">
                            <i class="fas fa-concierge-bell text-green-600 mr-2"></i>Pilih Layanan
                        </h2>
                        
                        <!-- Layanan Selection -->
                        <div>
                            <label for="layanan_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Layanan <span class="text-red-500">*</span>
                            </label>
                            <select name="layanan_id" id="layanan_id" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                    required>
                                <option value="">-- Pilih Layanan Servis --</option>
                                @foreach($layanans as $layanan)
                                    <option value="{{ $layanan->id }}" {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}>
                                        {{ $layanan->nama_layanan }} - {{ $layanan->harga_formatted }}
                                    </option>
                                @endforeach
                            </select>
                            @error('layanan_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Selected Layanan Details -->
                        <div id="layananDetails" class="hidden bg-green-50 border border-green-200 rounded-lg p-4">
                            <h4 class="font-semibold text-green-800 mb-2">Detail Layanan:</h4>
                            <div class="text-sm text-green-700 space-y-1">
                                <p id="detailNama"></p>
                                <p id="detailHarga"></p>
                                <p id="detailEstimasi"></p>
                                <p id="detailDeskripsi"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Jadwal Selection -->
                    <div class="space-y-6">
                        <h2 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-3">
                            <i class="fas fa-calendar-alt text-green-600 mr-2"></i>Pilih Jadwal
                        </h2>
                        
                        <!-- Jadwal Selection -->
                        <div>
                            <label for="jadwal_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Jadwal Tersedia <span class="text-red-500">*</span>
                            </label>
                            <select name="jadwal_id" id="jadwal_id" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                                    required>
                                <option value="">-- Pilih Jadwal --</option>
                                @foreach($jadwals as $jadwal)
                                    <option value="{{ $jadwal->id }}" {{ old('jadwal_id') == $jadwal->id ? 'selected' : '' }}>
                                        {{ $jadwal->tanggal_formatted }} - {{ $jadwal->jam_mulai }} ({{ $jadwal->mekanik->user->name }})
                                        - Tersisa: {{ $jadwal->kapasitas - $jadwal->kuota_terisi }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jadwal_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Selected Jadwal Details -->
                        <div id="jadwalDetails" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h4 class="font-semibold text-blue-800 mb-2">Detail Jadwal:</h4>
                            <div class="text-sm text-blue-700 space-y-1">
                                <p id="detailTanggal"></p>
                                <p id="detailJam"></p>
                                <p id="detailMekanik"></p>
                                <p id="detailKuota"></p>
                            </div>
                        </div>

                        <!-- User Info -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Informasi Anda:</h4>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                                <p><strong>Telepon:</strong> {{ Auth::user()->phone ?? 'Belum diisi' }}</p>
                            </div>
                            @if(!Auth::user()->phone)
                                <p class="text-xs text-red-600 mt-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Lengkapi nomor telepon di profil Anda untuk memudahkan komunikasi
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-8 mt-8 border-t border-gray-200">
                    <a href="{{ route('user.home') }}" 
                       class="px-6 py-3 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium shadow-lg">
                        <i class="fas fa-calendar-check mr-2"></i>Konfirmasi Booking
                    </button>
                </div>
            </form>
        </div>

        <!-- Booking Information -->
        <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-yellow-800 mb-3">
                <i class="fas fa-info-circle mr-2"></i>Informasi Penting
            </h3>
            <ul class="text-sm text-yellow-700 space-y-2">
                <li>• Booking harus dilakukan minimal 2 jam sebelum waktu servis</li>
                <li>• Batalkan booking jika tidak bisa hadir untuk membuka kuota bagi pelanggan lain</li>
                <li>• Datailah 15 menit sebelum waktu servis yang dipilih</li>
                <li>• Hubungi kami jika ada perubahan jadwal</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Layanan data for dynamic display
    const layanans = {
        @foreach($layanans as $layanan)
        {{ $layanan->id }}: {
            nama: '{{ $layanan->nama_layanan }}',
            harga: '{{ $layanan->harga_formatted }}',
            estimasi: '{{ $layanan->estimasi_formatted }}',
            deskripsi: '{{ $layanan->deskripsi }}'
        },
        @endforeach
    };

    // Jadwal data for dynamic display
    const jadwals = {
        @foreach($jadwals as $jadwal)
        {{ $jadwal->id }}: {
            tanggal: '{{ $jadwal->tanggal_formatted }}',
            jam: '{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}',
            mekanik: '{{ $jadwal->mekanik->user->name }}',
            kuota: '{{ $jadwal->kuota_terisi }}/{{ $jadwal->kapasitas }}'
        },
        @endforeach
    };

    // Layanan selection handler
    document.getElementById('layanan_id').addEventListener('change', function() {
        const layananId = this.value;
        const detailsDiv = document.getElementById('layananDetails');
        
        if (layananId && layanans[layananId]) {
            const layanan = layanans[layananId];
            document.getElementById('detailNama').textContent = `Layanan: ${layanan.nama}`;
            document.getElementById('detailHarga').textContent = `Harga: ${layanan.harga}`;
            document.getElementById('detailEstimasi').textContent = `Estimasi: ${layanan.estimasi}`;
            document.getElementById('detailDeskripsi').textContent = `Deskripsi: ${layanan.deskripsi}`;
            detailsDiv.classList.remove('hidden');
        } else {
            detailsDiv.classList.add('hidden');
        }
    });

    // Jadwal selection handler
    document.getElementById('jadwal_id').addEventListener('change', function() {
        const jadwalId = this.value;
        const detailsDiv = document.getElementById('jadwalDetails');
        
        if (jadwalId && jadwals[jadwalId]) {
            const jadwal = jadwals[jadwalId];
            document.getElementById('detailTanggal').textContent = `Tanggal: ${jadwal.tanggal}`;
            document.getElementById('detailJam').textContent = `Jam: ${jadwal.jam}`;
            document.getElementById('detailMekanik').textContent = `Mekanik: ${jadwal.mekanik}`;
            document.getElementById('detailKuota').textContent = `Kuota: ${jadwal.kuota}`;
            detailsDiv.classList.remove('hidden');
        } else {
            detailsDiv.classList.add('hidden');
        }
    });
</script>
@endpush
@endsection