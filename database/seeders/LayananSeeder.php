<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            [
                'nama_layanan' => 'Ganti Oli',
                'estimasi_waktu' => 30,
                'deskripsi' => 'Penggantian oli mesin standar',
                'harga' => 150000,
            ],
            [
                'nama_layanan' => 'Service Ringan',
                'estimasi_waktu' => 60,
                'deskripsi' => 'Service berkala ringan termasuk pengecekan komponen utama',
                'harga' => 300000,
            ],
            [
                'nama_layanan' => 'Service Berat',
                'estimasi_waktu' => 120,
                'deskripsi' => 'Service komprehensif termasuk tune-up dan pengecekan menyeluruh',
                'harga' => 600000,
            ],
        ];

        foreach ($layanans as $layanan) {
            Layanan::create($layanan);
        }
    }
}   