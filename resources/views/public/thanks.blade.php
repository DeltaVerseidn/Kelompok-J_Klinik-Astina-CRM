<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - Klinik Utama Astina</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F7F9] min-h-screen flex items-center justify-center p-3 sm:p-6 font-sans">

    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg overflow-hidden my-4">
        <div class="bg-[#C58B0F] py-6 sm:py-8 px-4 sm:px-6 text-center text-white">
            <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white rounded-xl mx-auto mb-3 flex items-center justify-center shadow p-1.5">
                <img src="{{ asset('images/logo-astina.png') }}" alt="Logo Klinik Astina" class="w-full h-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span style="display:none;" class="text-[#C58B0F] font-bold text-lg sm:text-xl">KA</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">Klinik Utama Astina</h1>
            <p class="text-xs sm:text-sm text-amber-100 mt-1">Form Reservasi & Pendaftaran Online Pasien</p>
        </div>

        <div class="py-12 sm:py-20 px-6 sm:px-8 text-center">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug">
                Terima Kasih Telah<br>mengisi Form
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-4 leading-relaxed max-w-md mx-auto">
                Data anda akan diserahkan ke admin, silahkan datang ke klinik sesuai jadwal yang sudah diisi. Terima kasih sehat selalu.
            </p>
            <div class="mt-8">
                <a href="{{ route('pendaftaran.form') }}" class="inline-block w-full sm:w-auto px-6 py-2.5 rounded-lg border border-[#C58B0F] text-xs font-bold text-[#C58B0F] hover:bg-[#C58B0F] hover:text-white transition">
                    &larr; Kembali ke Form Pendaftaran
                </a>
            </div>
        </div>
    </div>

</body>
</html>