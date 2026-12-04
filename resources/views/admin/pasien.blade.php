@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('header_title', 'DATA PASIEN')

@section('content')
<div class="space-y-6">
    <!-- 3 Kartu Atas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-300">
            <span class="text-xs font-semibold text-slate-600">Pesan Masuk Hari Ini</span>
            <div class="text-3xl font-extrabold text-slate-900 my-1">{{ $pesanHariIni }}</div>
            <span class="text-xs text-slate-500">Pasien</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-300">
            <span class="text-xs font-semibold text-slate-600">Pengingat Kontrol (H-1)</span>
            <div class="text-3xl font-extrabold text-slate-900 my-1">{{ $pengingatH1 }}</div>
            <span class="text-xs text-slate-500">Jadwal Menunggu</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-300">
            <span class="text-xs font-semibold text-slate-600">Pemantauan Pasca (H+1)</span>
            <div class="text-3xl font-extrabold text-slate-900 my-1">{{ $pemantauanH1 }}</div>
            <span class="text-xs text-slate-500">Pesan Siap Kirim</span>
        </div>
    </div>

    <!-- Tabel Data Pasien + Pencarian -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100 space-y-5">
        <form method="GET" action="{{ route('admin.pasien') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="relative w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari Pasien..."
                    class="w-full px-4 py-2 border border-amber-400 rounded-xl text-sm focus:outline-none">
            </div>

            <div class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2 bg-slate-100 rounded-xl text-sm font-medium text-slate-700">
                    <option value="">Filter Status (Semua)</option>
                    <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="Siap Kirim Pesan" {{ request('status') == 'Siap Kirim Pesan' ? 'selected' : '' }}>Siap Kirim Pesan</option>
                    <option value="Sudah Dihubungi" {{ request('status') == 'Sudah Dihubungi' ? 'selected' : '' }}>Sudah Dihubungi</option>
                    <option value="Dikonfirmasi Hadir" {{ request('status') == 'Dikonfirmasi Hadir' ? 'selected' : '' }}>Dikonfirmasi Hadir</option>
                </select>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[680px]">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-800 text-sm font-bold">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Jenis Layanan</th>
                        <th class="py-3 px-4">Tanggal & Sesi</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($dataPasien as $index => $pasien)
                    <tr class="hover:bg-slate-50">
                        <td class="py-4 px-4">{{ $dataPasien->firstItem() + $index }}</td>
                        <td class="py-4 px-4">
                            <div class="font-semibold text-slate-900">{{ $pasien->nama_pasien }}</div>
                            <div class="text-xs text-slate-400">{{ $pasien->no_wa }}</div>
                        </td>
                        <td class="py-4 px-4">{{ $pasien->kategori_layanan }}</td>
                        <td class="py-4 px-4">
                            <div>{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}</div>
                            <div class="text-xs text-slate-400">{{ $pasien->sesi_jam }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <span id="status-badge-{{ $pasien->id }}" class="px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ in_array($pasien->status_crm, ['Sudah Dihubungi', 'Dikonfirmasi Hadir']) ? 'bg-emerald-50 text-emerald-700' : 'text-slate-700' }}">
                                {{ $pasien->status_crm }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <button type="button"
                                onclick="openModalWa(this)"
                                data-id="{{ $pasien->id }}"
                                data-nama="{{ $pasien->nama_pasien }}"
                                data-wa="{{ $pasien->no_wa }}"
                                data-layanan="{{ $pasien->kategori_layanan }}"
                                data-dokter="{{ $pasien->dokter }}"
                                data-tanggal="{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}"
                                data-sesi="{{ $pasien->sesi_jam }}"
                                data-jenis="Pesan CRM"
                                class="px-4 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-400 hover:bg-emerald-600 hover:text-white transition whitespace-nowrap">
                                Kirim WA
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data pasien tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $dataPasien->links() }}
        </div>
    </div>
</div>
@endsection