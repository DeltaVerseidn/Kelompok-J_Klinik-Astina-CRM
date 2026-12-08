<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $doctors = Doctor::where('status_aktif', 'Aktif')
            ->with(['services' => function ($query) {
                $query->where('status_layanan', 'Tersedia');
            }])
            ->get();

        return view('public.form', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien'       => 'required|string|max:255',
            'no_wa'             => 'required|string|max:20',
            'kategori_layanan'  => 'required|string',
            'tanggal_kunjungan' => 'required|date',
            'sesi_jam'          => 'required|string',
            'keluhan'           => 'nullable|string',
        ]);

        $service = Service::with('doctor')->where('nama_layanan', $request->kategori_layanan)->first();
        $namaDokter = ($service && $service->doctor) ? $service->doctor->nama_dokter : 'Dokter Klinik Astina';

        Reservation::create([
            'nama_pasien'       => $request->nama_pasien,
            'no_wa'             => $request->no_wa,
            'kategori_layanan'  => $request->kategori_layanan,
            'dokter'            => $namaDokter,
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