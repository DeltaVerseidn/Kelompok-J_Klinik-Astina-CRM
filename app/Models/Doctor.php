<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_dokter',
        'spesialisasi_poli',
        'jadwal_praktik',
        'status_aktif',
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}