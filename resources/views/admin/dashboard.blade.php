@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('header_title', 'Dashboard Utama - Manajemen WhatsApp & Reservasi')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Dashboard Utama</h2>
        <p class="text-sm text-slate-500">Ringkasan aktivitas reservasi, tren pendaftaran, dan pasien hari ini.</p>
    </div>

    <!-- 4 Kartu Statistik (Responsif: 1 kolom HP, 2 kolom Tablet, 4 kolom Desktop) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-500 uppercase">PENDAFTARAN HARI INI</span>
                <span class="px-2 py-0.5 text-[11px] font-bold {{ $persenTren >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} rounded-full">
                    {{ $persenTren >= 0 ? '+' . $persenTren : $persenTren }}%
                </span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $pendaftaranHariIni }}</span>
                <span class="text-xs text-slate-500">Pasien</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-3">Terakhir diperbarui baru saja</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-500 uppercase">JADWAL KONTROL (H-1)</span>
                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-amber-50 text-amber-600 border border-amber-200 rounded-full">Besok</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-[#D97706]">{{ $jadwalKontrolBesok }}</span>
                <span class="text-xs text-slate-500">Jadwal</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-3">Konfirmasi WA siap dikirim</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-500 uppercase">FOLLOW-UP PASCA (H+1)</span>
                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-full">Aktif</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-emerald-600">{{ $followUpKemarin }}</span>
                <span class="text-xs text-slate-500">Ibu/Bayi</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-3">Perlu evaluasi keluhan pasca layanan</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold text-slate-500 uppercase">TOTAL DATABASE</span>
                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-full">Aktif</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalDatabase) }}</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-3">Pasien terdaftar di sistem</p>
        </div>
    </div>

    <!-- Bagian Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-base text-slate-900">Grafik Tren Pendaftaran Pasien</h3>
                    <p class="text-xs text-slate-400">Visualisasi jumlah pasien yang mendaftar via Web & WA.</p>
                </div>
                <span class="px-3 py-1 bg-slate-100 text-xs font-bold rounded-lg text-slate-700">Bulanan</span>
            </div>
            <div class="h-64">
                <canvas id="chartTren"></canvas>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-base text-slate-900">Distribusi Layanan</h3>
                <p class="text-xs text-slate-400">Persentase minat pendaftaran pasien.</p>
            </div>
            <div class="h-48 my-2 flex items-center justify-center">
                <canvas id="chartLayanan"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-slate-100">
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> USG ({{ $distribusi['usg'] }}%)</div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span> Imunisasi ({{ $distribusi['imunisasi'] }}%)</div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-900"></span> Promil ({{ $distribusi['promil'] }}%)</div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span> Lainnya ({{ $distribusi['lainnya'] }}%)</div>
            </div>
        </div>
    </div>
</div>

<script>
    new Chart(document.getElementById('chartTren'), {
        type: 'line',
        data: {
            labels: @json($labelBulan),
            datasets: [{
                label: 'Pasien',
                data: @json($dataTrenBulanan),
                borderColor: '#D97706',
                backgroundColor: 'rgba(217, 119, 6, 0.12)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            },
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('chartLayanan'), {
        type: 'doughnut',
        data: {
            labels: ['USG Kandungan', 'Imunisasi', 'Program Hamil', 'Lainnya'],
            datasets: [{
                data: [{{ $distribusi['usg'] }}, {{ $distribusi['imunisasi'] }}, {{ $distribusi['promil'] }}, {{ $distribusi['lainnya'] }}],
                backgroundColor: ['#F59E0B', '#0D9488', '#78350F', '#94A3B8'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } }
    });
</script>
@endsection