<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        return view('public.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'kategori_layanan' => 'required|string',
            'tanggal_kunjungan' => 'required|date',
            'sesi_jam' => 'required|string',
            'keluhan' => 'nullable|string',
        ]);

        $layanan = $request->kategori_layanan;
        if (str_contains($layanan, 'Anak') || str_contains($layanan, 'Imunisasi') || str_contains($layanan, 'Perinatologi') || str_contains($layanan, 'Gizi')) {
            $dokter = 'dr. Andita Delifauzan Syabana, Sp.A';
        } elseif (str_contains($layanan, 'Poli Umum')) {
            $dokter = 'dr. Umi Fatmah';
        } else {
            $dokter = 'dr. Iwan Irawan, Sp.OG';
        }

        Reservation::create([
            'nama_pasien' => $request->nama_pasien,
            'no_wa' => $request->no_wa,
            'kategori_layanan' => $layanan,
            'dokter' => $dokter,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'sesi_jam' => $request->sesi_jam,
            'keluhan' => $request->keluhan,
            'status_verifikasi' => 'Belum Dikonfirmasi',
            'status_crm' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('pendaftaran.thanks');
    }

    public function thanks()
    {
        return view('public.thanks');
    }
}