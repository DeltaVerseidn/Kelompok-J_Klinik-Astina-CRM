<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pasien');
        $table->string('no_wa');
        $table->string('kategori_layanan');
        $table->string('dokter')->default('dr. Iwan Irawan, Sp.OG');
        $table->date('tanggal_kunjungan');
        $table->string('sesi_jam');
        $table->text('keluhan')->nullable();
        $table->enum('status_verifikasi', ['Belum Dikonfirmasi', 'Sudah Dikonfirmasi'])->default('Belum Dikonfirmasi');
        $table->enum('status_crm', ['Menunggu Konfirmasi', 'Siap Kirim Pesan', 'Belum Dihubungi', 'Sudah Dihubungi', 'Dikonfirmasi Hadir'])->default('Menunggu Konfirmasi');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reservations');
    }
};