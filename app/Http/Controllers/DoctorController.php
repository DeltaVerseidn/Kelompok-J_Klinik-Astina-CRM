<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::query();

        if ($request->filled('search')) {
            $query->where('nama_dokter', 'like', '%' . $request->search . '%')
                  ->orWhere('spesialisasi_poli', 'like', '%' . $request->search . '%');
        }

        $doctors = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.dokter', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dokter'       => 'required|string|max:255',
            'spesialisasi_poli' => 'required|string|max:255',
            'jadwal_praktik'    => 'required|string|max:255',
            'status_aktif'      => 'required|in:Aktif,Cuti',
        ]);

        Doctor::create($request->all());

        return back()->with('toast_success', 'Data dokter berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_dokter'       => 'required|string|max:255',
            'spesialisasi_poli' => 'required|string|max:255',
            'jadwal_praktik'    => 'required|string|max:255',
            'status_aktif'      => 'required|in:Aktif,Cuti',
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());

        return back()->with('toast_success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return back()->with('toast_success', 'Data dokter berhasil dihapus.');
    }
}