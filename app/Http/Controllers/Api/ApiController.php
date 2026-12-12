<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CrmTemplate;
use App\Models\Doctor;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function getDokter()
    {
        $dokter = Doctor::where('status_aktif', 'Aktif')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar dokter aktif Klinik Utama Astina',
            'data' => $dokter
        ], 200);
    }

    public function getLayanan()
    {
        $layanan = Service::where('status_layanan', 'Tersedia')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar layanan tersedia',
            'data' => $layanan
        ], 200);
    }

    public function getTemplates()
    {
        $templates = CrmTemplate::where('status_aktif', 'Aktif')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar template WhatsApp CRM',
            'data' => $templates
        ], 200);
    }
}