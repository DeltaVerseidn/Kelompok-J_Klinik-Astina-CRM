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
            'no_wa'          => 'required|string',
            'jenis_pesan'    => 'required|string',
            'pesan'          => 'required|string',
        ]);

        // Normalisasi nomor telepon ke format internasional Indonesia (628xxx)
        $nomorBersih = preg_replace('/[^0-9]/', '', $request->no_wa);
        if (str_starts_with($nomorBersih, '0')) {
            $nomorBersih = '62' . substr($nomorBersih, 1);
        } elseif (!str_starts_with($nomorBersih, '62')) {
            $nomorBersih = '62' . $nomorBersih;
        }

        $token = env('FONNTE_TOKEN');
        $statusKirim = 'Terkirim';

        // Jika token API Fonnte diisi di .env, kirim via API Gateway
        if (!empty($token)) {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target'      => $nomorBersih,
                'message'     => $request->pesan,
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
            'no_tujuan'      => $nomorBersih,
            'jenis_pesan'    => $request->jenis_pesan,
            'isi_pesan'      => $request->pesan,
            'status_kirim'   => $statusKirim,
        ]);

        // Perbarui status pasien di tabel reservations
        $pasien = Reservation::findOrFail($request->reservation_id);
        $statusBaru = $request->jenis_pesan === 'Jadwal Kontrol (H-1)'
            ? 'Dikonfirmasi Hadir'
            : 'Sudah Dihubungi';

        $pasien->update([
            'status_crm' => $statusBaru,
        ]);

        // Buat link WhatsApp Web otomatis
        $waUrl = 'https://web.whatsapp.com/send?phone=' . $nomorBersih . '&text=' . rawurlencode($request->pesan);

        return response()->json([
            'success'     => true,
            'message'     => 'Status diperbarui & membuka WhatsApp Web...',
            'status_baru' => $statusBaru,
            'wa_url'      => $waUrl,
        ]);
    }
}