<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'no_tujuan',
        'jenis_pesan',
        'isi_pesan',
        'status_kirim',
    ];
}