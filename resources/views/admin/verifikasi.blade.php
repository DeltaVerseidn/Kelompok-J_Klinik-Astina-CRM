@extends('layouts.admin')

@section('title', 'Verifikasi Pasien')
@section('header_title', 'Verifikasi Pasien')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Verifikasi Pendaftaran Masuk (Sisi Admin)</h2>
        <p class="text-sm text-slate-500">Permintaan booking jadwal dari form online pasien yang membutuhkan konfirmasi admin.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="font-bold text-base text-slate-900">Daftar Calon Pasien</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-slate-200/80 text-slate-800 text-xs font-bold uppercase">
                        <th class="py-3.5 px-5">Tanggal Daftar</th>
                        <th class="py-3.5 px-5">Nama Pasien & Kontak</th>
                        <th class="py-3.5 px-5">Layanan & Dokter</th>
                        <th class="py-3.5 px-5">Rencana Jadwal</th>
                        <th class="py-3.5 px-5 text-center">Status</th>
                        <th class="py-3.5 px-5 text-center">Konfirmasi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse($calonPasien as $pasien)
                    <tr class="hover:bg-slate-50">
                        <td class="py-4 px-5 text-slate-700">{{ $pasien->created_at->format('d/m/Y') }}</td>
                        <td class="py-4 px-5">
                            <div class="font-bold text-slate-900">{{ $pasien->nama_pasien }}</div>
                            <div class="text-xs text-slate-500">{{ $pasien->no_wa }}</div>
                            @if($pasien->keluhan)
                                <div class="text-xs text-slate-400 mt-0.5">• {{ $pasien->keluhan }}</div>
                            @endif
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-medium text-slate-800">{{ $pasien->kategori_layanan }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $pasien->dokter }}</div>
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $pasien->sesi_jam }}</div>
                        </td>
                        <td class="py-4 px-5 text-center">
                            @if($pasien->status_verifikasi === 'Sudah Dikonfirmasi')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-300 whitespace-nowrap">
                                    Sudah Dikonfirmasi
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300 whitespace-nowrap">
                                    Belum Dikonfirmasi
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                @if($pasien->status_verifikasi === 'Belum Dikonfirmasi')
                                    <form action="{{ route('admin.verifikasi.konfirmasi', $pasien->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-emerald-400 text-emerald-700 hover:bg-emerald-600 hover:text-white transition whitespace-nowrap">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @else
                                   <button type="button"
                                        onclick="openModalWa(this)"
                                        data-id="{{ $pasien->id }}"
                                        data-nama="{{ $pasien->nama_pasien }}"
                                        data-wa="{{ $pasien->no_wa }}"
                                        data-layanan="{{ $pasien->kategori_layanan }}"
                                        data-dokter="{{ $pasien->dokter }}"
                                        data-tanggal="{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}"
                                        data-sesi="{{ $pasien->sesi_jam }}"
                                        data-jenis="Konfirmasi Reservasi"
                                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-700 transition whitespace-nowrap">
                                        Kirim WA
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 text-sm">Belum ada data pendaftaran pasien masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $calonPasien->links() }}
        </div>
    </div>
</div>
@endsection