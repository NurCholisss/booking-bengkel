<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->foreignId('mekanik_id')->constrained()->onDelete('cascade');
            $table->integer('kapasitas')->default(5); // total kapasitas per jadwal
            $table->integer('kuota_terisi')->default(0); // jumlah booking yang sudah terisi
            $table->boolean('status')->default(true); // aktif/nonaktif
            $table->timestamps();

            // Index for performance
            $table->index(['tanggal', 'status']);
            $table->index(['mekanik_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};