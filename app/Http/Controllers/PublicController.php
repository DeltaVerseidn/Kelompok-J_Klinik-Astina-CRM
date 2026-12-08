<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Doctor;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        // Ambil semua dokter yang berstatus Aktif dari database
        $doctors = Doctor::where('status_aktif', 'Aktif')->get();

        return view('public.form', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien'       => 'required|string|max:255',
            'no_wa'             => 'required|string|max:20',
            'kategori_layanan'  => 'required|string',
            'dokter'            => 'required|string',
            'tanggal_kunjungan' => 'required|date',
            'sesi_jam'          => 'required|string',
            'keluhan'           => 'nullable|string',
        ]);

        Reservation::create([
            'nama_pasien'       => $request->nama_pasien,
            'no_wa'             => $request->no_wa,
            'kategori_layanan'  => $request->kategori_layanan,
            'dokter'            => $request->dokter,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'sesi_jam'          => $request->sesi_jam,
            'keluhan'           => $request->keluhan,
            'status_verifikasi' => 'Belum Dikonfirmasi',
            'status_crm'        => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('pendaftaran.thanks');
    }

    public function thanks()
    {
        return view('public.thanks');
    }
}