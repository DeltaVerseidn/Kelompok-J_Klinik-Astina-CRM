<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\CrmTemplate;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Admin Default
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin Klinik Astina',
                'password' => Hash::make('12345678'),
            ]
        );

        // 2. Data Awal 3 Dokter Klinik Utama Astina
        $drIwan = Doctor::updateOrCreate(
            ['nama_dokter' => 'dr. Iwan Irawan, Sp.OG'],
            [
                'spesialisasi_poli' => 'Poli Kandungan & Kebidanan (Sp.OG)',
                'jadwal_praktik'    => 'Senin - Sabtu (08:00 - 21:00 WIB)',
                'status_aktif'      => 'Aktif',
            ]
        );

        $drAndita = Doctor::updateOrCreate(
            ['nama_dokter' => 'dr. Andita Delifauzan Syabana, Sp.A'],
            [
                'spesialisasi_poli' => 'Poli Anak & Perinatologi (Sp.A)',
                'jadwal_praktik'    => 'Senin - Sabtu (09:00 - 16:00 WIB)',
                'status_aktif'      => 'Aktif',
            ]
        );

        $drUmi = Doctor::updateOrCreate(
            ['nama_dokter' => 'dr. Umi Fatmah'],
            [
                'spesialisasi_poli' => 'Poli Umum',
                'jadwal_praktik'    => 'Setiap Hari (08:00 - 21:00 WIB)',
                'status_aktif'      => 'Aktif',
            ]
        );

        // 3. Data Awal Layanan per Dokter
        $servicesData = [
            // Layanan dr. Iwan Irawan, Sp.OG
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'USG Obstetri Ginekologi'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'USG Skrining Kelainan Kongenital Janin'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'USG 4 Dimensi HD Live'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Persalinan'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Pelayanan KB'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Penanganan Kehamilan Risiko Tinggi'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Program Hamil'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Kontrasepsi Haji dan Umroh'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Pelayanan Vaksin HPV'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Pelayanan Vaksin Influenza Ibu Hamil'],
            ['doctor_id' => $drIwan->id, 'nama_layanan' => 'Screening Ca Cervix'],

            // Layanan dr. Andita Delifauzan Syabana, Sp.A
            ['doctor_id' => $drAndita->id, 'nama_layanan' => 'Pelayanan Perinatologi / Neonatus'],
            ['doctor_id' => $drAndita->id, 'nama_layanan' => 'Konseling Tumbuh Kembang dan Imunisasi'],
            ['doctor_id' => $drAndita->id, 'nama_layanan' => 'Konseling Gizi, Nutrisi dan Alergi'],
            ['doctor_id' => $drAndita->id, 'nama_layanan' => 'Klinik Umum Anak'],

            // Layanan dr. Umi Fatmah
            ['doctor_id' => $drUmi->id, 'nama_layanan' => 'Poli Umum'],
        ];

        foreach ($servicesData as $srv) {
            Service::updateOrCreate(
                [
                    'doctor_id'    => $srv['doctor_id'],
                    'nama_layanan' => $srv['nama_layanan'],
                ],
                [
                    'status_layanan' => 'Tersedia',
                ]
            );
        }

        // 4. Data Awal Template Pesan WhatsApp CRM Klinik Utama Astina
        $templatesData = [
            [
                'kode_template'  => 'TPL-KONFIRMASI',
                'judul_template' => 'Konfirmasi Reservasi Pasien',
                'kategori'       => 'Konfirmasi',
                'isi_pesan'      => "Halo *{nama_pasien}*,\n\nReservasi Anda di *Klinik Utama Astina* telah kami konfirmasi dengan rincian:\n- Layanan: {kategori_layanan}\n- Dokter: {dokter}\n- Tanggal: {tanggal_kunjungan}\n- Sesi: {sesi_jam}\n\nMohon hadir 15 menit sebelum jadwal sesi. Terima kasih.",
                'status_aktif'   => 'Aktif',
            ],
            [
                'kode_template'  => 'TPL-H1-KONTROL',
                'judul_template' => 'Pengingat Jadwal Kontrol (H-1)',
                'kategori'       => 'Pengingat H-1',
                'isi_pesan'      => "Selamat pagi/siang *{nama_pasien}*,\n\nMengingatkan jadwal kunjungan/kontrol Anda besok di *Klinik Utama Astina*:\n- Layanan: {kategori_layanan}\n- Dokter: {dokter}\n- Tanggal: {tanggal_kunjungan}\n- Sesi: {sesi_jam}\n\nApabila berhalangan hadir, silakan balas pesan ini untuk penjadwalan ulang.",
                'status_aktif'   => 'Aktif',
            ],
            [
                'kode_template'  => 'TPL-H1-FOLLOWUP',
                'judul_template' => 'Follow-Up Kondisi Pasien (H+1)',
                'kategori'       => 'Follow-Up H+1',
                'isi_pesan'      => "Halo *{nama_pasien}*,\n\nTerima kasih telah mempercayakan pemeriksaan *{kategori_layanan}* bersama *{dokter}* di *Klinik Utama Astina*.\n\nBagaimana kondisi kesehatan Ibu/Ananda setelah pemeriksaan kemarin? Jika ada keluhan lanjutan atau pertanyaan obat, silakan hubungi kami kembali. Semoga sehat selalu.",
                'status_aktif'   => 'Aktif',
            ],
        ];

        foreach ($templatesData as $tpl) {
            CrmTemplate::updateOrCreate(
                ['kode_template' => $tpl['kode_template']],
                $tpl
            );
        }
    }
}