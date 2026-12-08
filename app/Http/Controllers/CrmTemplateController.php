<?php

namespace App\Http\Controllers;

use App\Models\CrmTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CrmTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = CrmTemplate::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul_template', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%')
                  ->orWhere('isi_pesan', 'like', '%' . $search . '%');
        }

        $templates = $query->orderBy('id', 'asc')->paginate(10);

        return view('admin.template_crm', compact('templates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_template' => 'required|string|max:255',
            'kategori'       => 'required|in:Konfirmasi,Pengingat H-1,Follow-Up H+1,Umum',
            'isi_pesan'      => 'required|string',
            'status_aktif'   => 'required|in:Aktif,Nonaktif',
        ]);

        CrmTemplate::create([
            'kode_template'  => 'TPL-' . strtoupper(Str::random(5)),
            'judul_template' => $request->judul_template,
            'kategori'       => $request->kategori,
            'isi_pesan'      => $request->isi_pesan,
            'status_aktif'   => $request->status_aktif,
        ]);

        return back()->with('toast_success', 'Template pesan CRM berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_template' => 'required|string|max:255',
            'kategori'       => 'required|in:Konfirmasi,Pengingat H-1,Follow-Up H+1,Umum',
            'isi_pesan'      => 'required|string',
            'status_aktif'   => 'required|in:Aktif,Nonaktif',
        ]);

        $template = CrmTemplate::findOrFail($id);
        $template->update($request->only([
            'judul_template',
            'kategori',
            'isi_pesan',
            'status_aktif',
        ]));

        return back()->with('toast_success', 'Template pesan CRM berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $template = CrmTemplate::findOrFail($id);
        $template->delete();

        return back()->with('toast_success', 'Template pesan CRM berhasil dihapus.');
    }
}