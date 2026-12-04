@extends('layouts.admin')

@section('title', 'Jadwal Kontrol (H-1)')
@section('header_title', 'Follow UP (H-1)')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Pengingat Jadwal Kontrol Hari Ini & Besok (H-1)</h2>
            <p class="text-sm text-slate-500">Konfirmasi kehadiran pasien untuk optimalisasi antrean dokter klinik.</p>
        </div>
        <span class="px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 text-xs font-bold self-start sm:self-auto shrink-0">
            📅 Jadwal Terdekat ({{ $jadwalBesok->total() }} Pasien)
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($jadwalBesok as $pasien)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold">
                    🕒 {{ $pasien->sesi_jam }}
                </span>
                <span id="status-badge-{{ $pasien->id }}" class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $pasien->status_crm === 'Dikonfirmasi Hadir' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-100 text-amber-800' }}">
                    {{ $pasien->status_crm }}
                </span>
            </div>

            <div>
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-bold text-base text-slate-900">{{ $pasien->nama_pasien }}</h3>
                    @if(\Carbon\Carbon::parse($pasien->tanggal_kunjungan)->isToday())
                        <span class="px-2 py-0.5 rounded bg-red-50 text-red-700 border border-red-200 text-[10px] font-bold uppercase shrink-0">Hari Ini</span>
                    @else
                        <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold uppercase shrink-0">Besok (H-1)</span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-0.5">No. HP: {{ $pasien->no_wa }}</p>

                <div class="mt-3 p-3 bg-slate-50 rounded-xl text-xs space-y-1">
                    <div><span class="text-slate-400">Tanggal:</span> <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}</span></div>
                    <div><span class="text-slate-400">Layanan:</span> <span class="font-semibold text-slate-800">{{ $pasien->kategori_layanan }}</span></div>
                    <div><span class="text-slate-400">Dokter:</span> <span class="font-semibold text-slate-800">{{ $pasien->dokter }}</span></div>
                </div>
            </div>

            <button type="button"
                onclick="openModalWa(this)"
                data-id="{{ $pasien->id }}"
                data-nama="{{ $pasien->nama_pasien }}"
                data-wa="{{ $pasien->no_wa }}"
                data-layanan="{{ $pasien->kategori_layanan }}"
                data-dokter="{{ $pasien->dokter }}"
                data-tanggal="{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}"
                data-sesi="{{ $pasien->sesi_jam }}"
                data-jenis="Jadwal Kontrol (H-1)"
                class="w-full py-2.5 rounded-xl bg-emerald-100 hover:bg-emerald-600 text-emerald-900 hover:text-white border border-emerald-300 font-bold text-xs transition">
                💬 Kirim Reminder WA
            </button>
        </div>
        @empty
        <div class="col-span-full bg-white p-10 rounded-2xl text-center text-slate-400 text-sm border border-slate-100">
            Tidak ada jadwal kunjungan pasien untuk hari ini maupun besok (H-1).
        </div>
        @endforelse
    </div>

    <div>{{ $jadwalBesok->links() }}</div>
</div>
@endsection