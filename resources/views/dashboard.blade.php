<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Divisi — PMS Pembelajaran Room Division Prodi Perhotelan</title>
    <link rel="icon" type="image/png" href="/images/logo-hms.png">
    <link rel="apple-touch-icon" href="/images/logo-hms.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#070b14] text-white flex flex-col font-sans antialiased">
<!-- PMS Global Loading Screen -->
<div id="pms-loader" style="position:fixed;inset:0;z-index:99999;background:#070b14;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;transition:opacity 0.45s ease,visibility 0.45s ease;">
    <img src="/images/logo-hms.png" alt="Logo Poljan" style="width:76px;height:76px;object-fit:contain;animation:pmsPulse 1.6s ease-in-out infinite;">
    <div style="text-align:center;font-family:ui-sans-serif,system-ui,sans-serif;">
        <div style="font-size:18px;font-weight:800;letter-spacing:0.08em;color:#ffffff;">PMS</div>
        <div style="font-size:11px;font-weight:500;color:#6ee7b7;margin-top:2px;">Pembelajaran Room Division Prodi Perhotelan</div>
    </div>
    <div style="width:120px;height:3px;background:rgba(255,255,255,0.12);border-radius:9999px;overflow:hidden;margin-top:4px;">
        <div style="width:45%;height:100%;background:#10b981;border-radius:9999px;animation:pmsBar 1.1s ease-in-out infinite;"></div>
    </div>
</div>
<style>
    @keyframes pmsPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.07); opacity: 0.85; }
    }
    @keyframes pmsBar {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(300%); }
    }
</style>
<script>
    window.addEventListener('load', function () {
        var el = document.getElementById('pms-loader');
        if (el) {
            setTimeout(function () {
                el.style.opacity = '0';
                el.style.visibility = 'hidden';
                setTimeout(function () { el.remove(); }, 500);
            }, 250);
        }
    });
    // Cadangan jika load event lambat
    setTimeout(function () {
        var el = document.getElementById('pms-loader');
        if (el) {
            el.style.opacity = '0';
            el.style.visibility = 'hidden';
        }
    }, 2500);
</script>

    {{-- NAVBAR ATAS: Kiri (Logo + Judul), Kanan (User + Keluar) --}}
    <header class="w-full bg-[#064e3b] border-b border-emerald-900/60 shadow-md">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            {{-- Kiri --}}
            <div class="flex items-center gap-3 min-w-0">
                <img src="/images/logo-hms.png" alt="Logo Poljan" class="w-10 h-10 object-contain shrink-0">
                <div class="leading-tight truncate">
                    <div class="text-lg font-extrabold tracking-tight text-white">PMS</div>
                    <div class="text-[11px] font-medium text-emerald-200 truncate">Pembelajaran Room Division Prodi Perhotelan</div>
                </div>
            </div>

            {{-- Kanan --}}
            <div class="flex items-center gap-4 shrink-0">
                <div class="text-right hidden sm:block leading-tight">
                    <div class="text-sm font-bold text-white">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] font-semibold text-emerald-300">{{ auth()->user()->roleLabel() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold transition shadow-sm cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 flex flex-col items-center justify-center px-6 py-12">
        <div class="text-center mb-10">
            <img id="pms-center-logo" src="/images/logo-hms.png" alt="Logo Poljan" class="w-24 h-24 mx-auto mb-4 object-contain drop-shadow-lg">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Pilih Divisi Praktikum</h1>
            <p class="text-sm text-slate-400 mt-2">Silakan pilih ruang kerja Front Office atau Housekeeping.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-3xl">
            {{-- Kartu Front Office --}}
            <a href="{{ route('fo.index') }}" class="group bg-white text-slate-900 rounded-3xl p-8 shadow-xl border border-slate-100 hover:-translate-y-1 hover:shadow-2xl transition-all duration-200 flex flex-col items-center text-center">
                <div class="text-2xl font-extrabold text-slate-900 mb-2">Front Office</div>
                <p class="text-xs text-slate-500 mb-6">Visual Room Rack, Reservation, In-House &amp; FO Cashier</p>
                <span class="px-6 py-2.5 rounded-xl bg-[#065f46] group-hover:bg-[#047857] text-white text-sm font-bold transition shadow-sm">
                    Masuk Front Office
                </span>
            </a>

            {{-- Kartu Housekeeping --}}
            <a href="{{ route('hk.index') }}" class="group bg-white text-slate-900 rounded-3xl p-8 shadow-xl border border-slate-100 hover:-translate-y-1 hover:shadow-2xl transition-all duration-200 flex flex-col items-center text-center">
                <div class="text-2xl font-extrabold text-slate-900 mb-2">Housekeeping</div>
                <p class="text-xs text-slate-500 mb-6">Room Status Board &amp; Pengaturan Status Kamar</p>
                <span class="px-6 py-2.5 rounded-xl bg-slate-900 group-hover:bg-slate-800 text-white text-sm font-bold transition shadow-sm">
                    Masuk Housekeeping
                </span>
            </a>
        </div>
    </main>

</body>
</html>