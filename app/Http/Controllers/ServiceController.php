<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Doctor;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with('doctor');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_layanan', 'like', '%' . $search . '%')
                  ->orWhereHas('doctor', function ($q) use ($search) {
                      $q->where('nama_dokter', 'like', '%' . $search . '%')
                        ->orWhere('spesialisasi_poli', 'like', '%' . $search . '%');
                  });
        }

        $services = $query->orderBy('doctor_id', 'asc')->orderBy('id', 'asc')->paginate(10);
        $doctors  = Doctor::orderBy('nama_dokter', 'asc')->get();

        return view('admin.layanan', compact('services', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'      => 'required|exists:doctors,id',
            'nama_layanan'   => 'required|string|max:255',
            'status_layanan' => 'required|in:Tersedia,Nonaktif',
        ]);

        Service::create($request->only(['doctor_id', 'nama_layanan', 'status_layanan']));

        return back()->with('toast_success', 'Data layanan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'doctor_id'      => 'required|exists:doctors,id',
            'nama_layanan'   => 'required|string|max:255',
            'status_layanan' => 'required|in:Tersedia,Nonaktif',
        ]);

        $service = Service::findOrFail($id);
        $service->update($request->only(['doctor_id', 'nama_layanan', 'status_layanan']));

        return back()->with('toast_success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return back()->with('toast_success', 'Data layanan berhasil dihapus.');
    }
}