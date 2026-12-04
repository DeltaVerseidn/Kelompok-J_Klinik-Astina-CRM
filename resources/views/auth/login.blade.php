<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Klinik Utama Astina</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F7F9] min-h-screen flex items-center justify-center p-3 sm:p-6 font-sans">

    <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg overflow-hidden my-4">
        <div class="bg-[#C58B0F] py-6 sm:py-8 px-4 sm:px-6 text-center text-white">
            <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white rounded-xl mx-auto mb-3 flex items-center justify-center shadow p-1.5">
                <img src="{{ asset('images/logo-astina.png') }}" alt="Logo Klinik Astina" class="w-full h-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span style="display:none;" class="text-[#C58B0F] font-bold text-lg sm:text-xl">KA</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">Klinik Utama Astina</h1>
            <p class="text-xs sm:text-sm text-amber-100 mt-1">Panel Administrasi & WhatsApp CRM</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="p-5 sm:p-8 space-y-5">
            @csrf

            @if($errors->any())
                <div class="p-3 bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                    USERNAME <span class="text-red-500">*</span>
                </label>
                <input type="text" name="username" required placeholder="Masukkan Username Admin"
                    class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-[#C58B0F]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                    PASSWORD <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password" required placeholder="••••••••••••"
                    class="w-full px-3.5 sm:px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-[#C58B0F]">
            </div>

            <div class="pt-4 sm:pt-8 flex justify-end">
                <button type="submit"
                    class="w-full sm:w-auto px-8 py-3 sm:py-2.5 border border-[#C58B0F] text-slate-800 font-bold text-xs uppercase rounded-lg hover:bg-[#C58B0F] hover:text-white transition shadow-sm">
                    MASUK
                </button>
            </div>
        </form>
    </div>

</body>
</html>