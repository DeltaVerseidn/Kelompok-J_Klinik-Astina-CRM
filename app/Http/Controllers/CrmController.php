<?php

namespace App\Http\Controllers;

use App\Models\CrmLog;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CrmController extends Controller
{
    public function sendWhatsapp(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'no_wa' => 'required|string',
            'jenis_pesan' => 'required|string',
            'pesan' => 'required|string',
        ]);

        $token = env('FONNTE_TOKEN');
        $statusKirim = 'Terkirim';

        // Jika token API Fonnte sudah diisi di .env, tembak API WhatsApp Gateway sungguhan
        if (!empty($token)) {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $request->no_wa,
                'message' => $request->pesan,
                'countryCode' => '62',
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim pesan melalui WhatsApp Gateway.',
                ], 500);
            }
        }

        // Catat log pengiriman pesan ke database
        CrmLog::create([
            'reservation_id' => $request->reservation_id,
            'no_tujuan' => $request->no_wa,
            'jenis_pesan' => $request->jenis_pesan,
            'isi_pesan' => $request->pesan,
            'status_kirim' => $statusKirim,
        ]);

        // Perbarui status pasien di tabel reservations
        $pasien = Reservation::findOrFail($request->reservation_id);
        $statusBaru = $request->jenis_pesan === 'Jadwal Kontrol (H-1)'
            ? 'Dikonfirmasi Hadir'
            : 'Sudah Dihubungi';

        $pasien->update([
            'status_crm' => $statusBaru,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan Terkirim',
            'status_baru' => $statusBaru,
        ]);
    }
}