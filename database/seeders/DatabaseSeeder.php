<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Doctor;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin Klinik Astina',
                'password' => Hash::make('12345678'),
            ]
        );

        $doctors = [
            [
                'nama_dokter'       => 'dr. Iwan Irawan, Sp.OG',
                'spesialisasi_poli' => 'Poli Kandungan & Kebidanan (Sp.OG)',
                'jadwal_praktik'    => 'Senin - Sabtu (08:00 - 21:00 WIB)',
                'status_aktif'      => 'Aktif',
            ],
            [
                'nama_dokter'       => 'dr. Andita Delifauzan Syabana, Sp.A',
                'spesialisasi_poli' => 'Poli Anak & Perinatologi (Sp.A)',
                'jadwal_praktik'    => 'Senin - Sabtu (09:00 - 16:00 WIB)',
                'status_aktif'      => 'Aktif',
            ],
            [
                'nama_dokter'       => 'dr. Umi Fatmah',
                'spesialisasi_poli' => 'Poli Umum',
                'jadwal_praktik'    => 'Setiap Hari (08:00 - 21:00 WIB)',
                'status_aktif'      => 'Aktif',
            ],
        ];

        foreach ($doctors as $doc) {
            Doctor::updateOrCreate(
                ['nama_dokter' => $doc['nama_dokter']],
                $doc
            );
        }
    }
}