<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Online - Klinik Utama Astina</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F7F9] min-h-screen flex items-center justify-center p-3 sm:p-6 font-sans">

    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg overflow-hidden my-4">
        <!-- Header Emas -->
        <div class="bg-[#C58B0F] py-6 sm:py-8 px-4 sm:px-6 text-center text-white">
            <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white rounded-xl mx-auto mb-3 flex items-center justify-center shadow p-1.5">
                <img src="{{ asset('images/logo-astina.png') }}" alt="Logo Klinik Astina" class="w-full h-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span style="display:none;" class="text-[#C58B0F] font-bold text-lg sm:text-xl">KA</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">Klinik Utama Astina</h1>
            <p class="text-xs sm:text-sm text-amber-100 mt-1">Form Reservasi & Pendaftaran Online Pasien</p>
        </div>

        <!-- Body Form -->
        <form action="{{ route('pendaftaran.store') }}" method="POST" class="p-5 sm:p-8 space-y-4 sm:space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                    Nama Lengkap Pasien <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_pasien" required placeholder="Masukkan nama lengkap Ibu / Anak"
                    class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-[#C58B0F]">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                        Nomor WhatsApp Pasien <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" name="no_wa" required placeholder="08xxxxxxxxxx"
                        class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-[#C58B0F]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                        Kategori Layanan <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_layanan" required
                        class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:border-[#C58B0F]">
                        <option value="" disabled selected>-- Pilih Kategori Layanan --</option>
                        <optgroup label="Spesialis Kandungan (dr. Iwan Irawan, Sp.OG)">
                            <option value="USG Obstetri Ginekologi">USG Obstetri Ginekologi</option>
                            <option value="USG Skrining Kelainan Kongenital Janin">USG Skrining Kelainan Kongenital Janin</option>
                            <option value="USG 4 Dimensi HD Live">USG 4 Dimensi HD Live</option>
                            <option value="Persalinan">Persalinan</option>
                            <option value="Pelayanan KB">Pelayanan KB</option>
                            <option value="Penanganan Kehamilan Risiko Tinggi">Penanganan Kehamilan Risiko Tinggi</option>
                            <option value="Program Hamil">Program Hamil</option>
                            <option value="Kontrasepsi Haji dan Umroh">Kontrasepsi Haji dan Umroh</option>
                            <option value="Pelayanan Vaksin HPV">Pelayanan Vaksin HPV</option>
                            <option value="Pelayanan Vaksin Influenza Ibu Hamil">Pelayanan Vaksin Influenza Ibu Hamil</option>
                            <option value="Screening Ca Cervix">Screening Ca Cervix</option>
                        </optgroup>
                        <optgroup label="Spesialis Anak (dr. Andita Delifauzan Syabana, Sp.A)">
                            <option value="Pelayanan Perinatologi / Neonatus">Pelayanan Perinatologi / Neonatus</option>
                            <option value="Konseling Tumbuh Kembang dan Imunisasi">Konseling Tumbuh Kembang dan Imunisasi</option>
                            <option value="Konseling Gizi, Nutrisi dan Alergi">Konseling Gizi, Nutrisi dan Alergi</option>
                            <option value="Klinik Umum Anak">Klinik Umum Anak</option>
                        </optgroup>
                        <optgroup label="Poli Umum (dr. Umi Fatmah)">
                            <option value="Poli Umum">Poli Umum</option>
                        </optgroup>
                    </select>
                </div>
            </div>

            <!-- Pilihan Dokter Dinamis dari Database (CRUD Anggota 1) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                    Pilih Dokter & Jadwal Praktik <span class="text-red-500">*</span>
                </label>
                <select name="dokter" required
                    class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:border-[#C58B0F]">
                    <option value="" disabled selected>-- Pilih Dokter Praktik --</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->nama_dokter }}">
                            {{ $doc->nama_dokter }} — {{ $doc->spesialisasi_poli }} ({{ $doc->jadwal_praktik }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                        Pilih Tanggal Kunjungan <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_kunjungan" required min="{{ date('Y-m-d') }}"
                        class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-[#C58B0F]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                        Pilihan Sesi Jam <span class="text-red-500">*</span>
                    </label>
                    <select name="sesi_jam" required
                        class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:border-[#C58B0F]">
                        <option value="Pagi (09:00 - 12:00 WIB) - Sp.OG">Pagi (09:00 - 12:00 WIB) - Sp.OG</option>
                        <option value="Siang (14:00 - 16:00 WIB) - Sp.OG">Siang (14:00 - 16:00 WIB) - Sp.OG</option>
                        <option value="Malam (19:00 - 21:00 WIB) - Sp.OG">Malam (19:00 - 21:00 WIB) - Sp.OG</option>
                        <option value="Pagi Appointment H-1 (07:00 - 08:00 WIB) - Sp.A">Pagi Appointment H-1 (07:00 - 08:00 WIB) - Sp.A</option>
                        <option value="Sore (15:00 - 18:00 WIB) - Sp.A">Sore (15:00 - 18:00 WIB) - Sp.A</option>
                        <option value="Sore/Malam (16:00 - 20:00 WIB) - Poli Umum">Sore/Malam (16:00 - 20:00 WIB) - Poli Umum</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                    Catatan / Keluhan Singkat (Opsional)
                </label>
                <textarea name="keluhan" rows="3" placeholder="Contoh: Kontrol kehamilan bulan ke-5 atau bayi demam ringan"
                    class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-[#C58B0F]"></textarea>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                    class="w-full sm:w-auto px-8 py-3 sm:py-2.5 border border-[#C58B0F] text-slate-800 font-bold text-xs uppercase rounded-lg hover:bg-[#C58B0F] hover:text-white transition shadow-sm">
                    KIRIM
                </button>
            </div>
        </form>
    </div>

</body>
</html>