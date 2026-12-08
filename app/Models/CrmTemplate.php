<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_template',
        'judul_template',
        'kategori',
        'isi_pesan',
        'status_aktif',
    ];
}