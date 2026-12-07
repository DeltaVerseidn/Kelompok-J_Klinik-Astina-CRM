<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $hariIni = Carbon::today();
        $besok = Carbon::tomorrow();
        $kemarin = Carbon::yesterday();

        // 1. Pendaftaran masuk hari ini
        $pendaftaranHariIni = Reservation::whereDate('created_at', $hariIni)->count();
        $pendaftaranKemarin = Reservation::whereDate('created_at', $kemarin)->count();

        if ($pendaftaranKemarin > 0) {
            $persenTren = round((($pendaftaranHariIni - $pendaftaranKemarin) / $pendaftaranKemarin) * 100);
        } else {
            $persenTren = $pendaftaranHariIni > 0 ? 100 : 0;
        }

        // 2. Jadwal Kontrol (Hari Ini & Besok / H-1): Pasien SUDAH DIVERIFIKASI untuk jadwal hari ini s/d besok
        $jadwalKontrolBesok = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->whereBetween('tanggal_kunjungan', [$hariIni->toDateString(), $besok->toDateString()])
            ->count();

        // 3. Follow-up (H+1): Pasien SUDAH DIVERIFIKASI yang sudah melakukan pelayanan KEMARIN
        $followUpKemarin = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->whereDate('tanggal_kunjungan', $kemarin)
            ->count();

        // 4. Total Database: Hanya pasien yang SUDAH DIVERIFIKASI
        $totalDatabase = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')->count();

        // Distribusi layanan dari pasien yang sudah terverifikasi
        $totalSemua = $totalDatabase > 0 ? $totalDatabase : 1;
        $usgCount = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->where('kategori_layanan', 'like', '%USG%')->count();
        $imunisasiCount = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->where('kategori_layanan', 'like', '%Imunisasi%')->count();
        $promilCount = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->where('kategori_layanan', 'like', '%Program Hamil%')->count();
        $lainnyaCount = max(0, $totalDatabase - ($usgCount + $imunisasiCount + $promilCount));

        $distribusi = [
            'usg' => round(($usgCount / $totalSemua) * 100),
            'imunisasi' => round(($imunisasiCount / $totalSemua) * 100),
            'promil' => round(($promilCount / $totalSemua) * 100),
            'lainnya' => round(($lainnyaCount / $totalSemua) * 100),
        ];

        // Grafik tren 7 bulan terakhir
        $labelBulan = [];
        $dataTrenBulanan = [];
        for ($i = 6; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $labelBulan[] = $bulan->translatedFormat('F');
            $dataTrenBulanan[] = Reservation::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->count();
        }

        return view('admin.dashboard', compact(
            'pendaftaranHariIni',
            'persenTren',
            'jadwalKontrolBesok',
            'followUpKemarin',
            'totalDatabase',
            'distribusi',
            'labelBulan',
            'dataTrenBulanan'
        ));
    }

    public function verifikasi()
    {
        $calonPasien = Reservation::orderByRaw("FIELD(status_verifikasi, 'Belum Dikonfirmasi', 'Sudah Dikonfirmasi')")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.verifikasi', compact('calonPasien'));
    }

    public function konfirmasiPasien($id)
    {
        $pasien = Reservation::findOrFail($id);
        $pasien->update([
            'status_verifikasi' => 'Sudah Dikonfirmasi',
            'status_crm' => 'Siap Kirim Pesan',
        ]);

        return back()->with('toast_success', 'Pasien Dikonfirmasi & Masuk ke Data Pasien');
    }

    public function jadwalKontrol()
    {
        $hariIni = Carbon::today()->toDateString();
        $besok = Carbon::tomorrow()->toDateString();

        // Pasien SUDAH DIVERIFIKASI yang jadwalnya HARI INI (same-day) maupun BESOK (H-1)
        $jadwalBesok = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->whereBetween('tanggal_kunjungan', [$hariIni, $besok])
            ->orderBy('tanggal_kunjungan', 'asc')
            ->orderBy('sesi_jam', 'asc')
            ->paginate(9);

        return view('admin.kontrol', compact('jadwalBesok'));
    }

    public function followUp()
    {
        $kemarin = Carbon::yesterday();

        // Pasien SUDAH DIVERIFIKASI yang sudah melewati jadwal pelayanan KEMARIN (H+1)
        $pasienKemarin = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->whereDate('tanggal_kunjungan', $kemarin)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.followup', compact('pasienKemarin'));
    }

    public function dataPasien(Request $request)
    {
        $hariIni = Carbon::today()->toDateString();
        $besok = Carbon::tomorrow()->toDateString();

        $query = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pasien', 'like', '%' . $request->search . '%')
                  ->orWhere('no_wa', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status_crm', $request->status);
        }

        $dataPasien = $query->orderBy('created_at', 'desc')->paginate(10);

        $pesanHariIni = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->whereDate('created_at', Carbon::today())
            ->count();
        $pengingatH1 = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->whereBetween('tanggal_kunjungan', [$hariIni, $besok])
            ->count();
        $pemantauanH1 = Reservation::where('status_verifikasi', 'Sudah Dikonfirmasi')
            ->whereDate('tanggal_kunjungan', Carbon::yesterday())
            ->count();

        return view('admin.pasien', compact(
            'dataPasien',
            'pesanHariIni',
            'pengingatH1',
            'pemantauanH1'
        ));
    }

    public function tambahPasien(Request $request)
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

        return redirect()->route('admin.verifikasi')->with('success', 'Data pasien berhasil ditambahkan, silakan lakukan verifikasi.');
    }

    public function updatePasien(Request $request, $id)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'kategori_layanan' => 'required|string',
            'tanggal_kunjungan' => 'required|date',
            'sesi_jam' => 'required|string',
            'keluhan' => 'nullable|string',
        ]);

        $pasien = Reservation::findOrFail($id);

        // Otomatis perbarui dokter penanggung jawab jika kategori layanan diubah
        $layanan = $request->kategori_layanan;
        if (str_contains($layanan, 'Anak') || str_contains($layanan, 'Imunisasi') || str_contains($layanan, 'Perinatologi') || str_contains($layanan, 'Gizi')) {
            $dokter = 'dr. Andita Delifauzan Syabana, Sp.A';
        } elseif (str_contains($layanan, 'Poli Umum')) {
            $dokter = 'dr. Umi Fatmah';
        } else {
            $dokter = 'dr. Iwan Irawan, Sp.OG';
        }

        // Cek apakah tanggal kunjungan berubah
        $tanggalLama = Carbon::parse($pasien->tanggal_kunjungan)->toDateString();
        $tanggalBaru = Carbon::parse($request->tanggal_kunjungan)->toDateString();
        $tanggalBerubah = $tanggalLama !== $tanggalBaru;

        $pasien->update([
            'nama_pasien' => $request->nama_pasien,
            'no_wa' => $request->no_wa,
            'kategori_layanan' => $layanan,
            'dokter' => $dokter,
            'tanggal_kunjungan' => $tanggalBaru,
            'sesi_jam' => $request->sesi_jam,
            'keluhan' => $request->keluhan,
            // Jika jadwal digeser ke tanggal baru, reset status_crm ke 'Siap Kirim Pesan'
            'status_crm' => $tanggalBerubah ? 'Siap Kirim Pesan' : $pasien->status_crm,
        ]);

        return back()->with('toast_success', 'Data pasien berhasil diperbarui dan disinkronkan.');
    }

    public function deletePasien($id)
    {
        $pasien = Reservation::findOrFail($id);
        $pasien->delete();

        return back()->with('toast_success', 'Data pasien berhasil dihapus.');
    }
}