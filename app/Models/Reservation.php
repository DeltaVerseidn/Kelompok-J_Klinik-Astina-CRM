<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pasien',
        'no_wa',
        'kategori_layanan',
        'dokter',
        'tanggal_kunjungan',
        'sesi_jam',
        'keluhan',
        'status_verifikasi',
        'status_crm',
    ];
}