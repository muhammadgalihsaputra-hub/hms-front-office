<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <meta charset="UTF-8">
    
    <title>Select Department — PMS Room Division Prodi Perhotelan</title>
    <link rel="icon" type="image/png" href="/images/logo-hms.png">
    <link rel="apple-touch-icon" href="/images/logo-hms.png">
    <script src="https://cdn.tailwindcss.com"></script>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<style id="pms-responsive-modern">
    /* 1. Anti geser kanan-kiri & tinggi layar penuh yang paten */
    html, body {
        max-width: 100vw !important;
        overflow-x: hidden !important;
        min-height: 100vh !important;
        -webkit-font-smoothing: antialiased;
        background-attachment: fixed;
    }

    /* 2. Area konten utama selalu mengisi penuh tanpa ruang kosong aneh */
    main, .main-content, #main-content {
        width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }

    /* 3. Grid kartu kamar responsif & rapi untuk 30 kamar (HP -> Tablet -> Desktop) */
    .room-grid,
    [class*="grid-cols-"]:has(.room-card),
    [class*="grid-cols-"]:has([data-room-status]) {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 0.75rem !important;
        width: 100% !important;
    }
    @media (min-width: 640px) {
        .room-grid,
        [class*="grid-cols-"]:has(.room-card),
        [class*="grid-cols-"]:has([data-room-status]) {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 0.875rem !important;
        }
    }
    @media (min-width: 1024px) {
        .room-grid,
        [class*="grid-cols-"]:has(.room-card),
        [class*="grid-cols-"]:has([data-room-status]) {
            grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
            gap: 1rem !important;
        }
    }
    @media (min-width: 1440px) {
        .room-grid,
        [class*="grid-cols-"]:has(.room-card),
        [class*="grid-cols-"]:has([data-room-status]) {
            grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
        }
    }

    /* 4. Kartu kamar proporsional, modern & tinggi seragam (tidak timpang) */
    .room-card, [data-room-status] {
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        border-radius: 1rem !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05) !important;
        transition: transform 0.18s ease, box-shadow 0.18s ease !important;
    }
    .room-card:hover, [data-room-status]:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.09) !important;
    }

    /* 5. Baris filter status HK: scroll horizontal mulus di HP, rapi di Desktop */
    div:has(> .room-filter-btn) {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        gap: 0.5rem !important;
        padding-bottom: 0.35rem !important;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    div:has(> .room-filter-btn)::-webkit-scrollbar {
        display: none;
    }
    .room-filter-btn {
        flex: 0 0 auto !important;
        white-space: nowrap !important;
    }
    @media (min-width: 1024px) {
        div:has(> .room-filter-btn) {
            flex-wrap: wrap !important;
            overflow-x: visible !important;
        }
    }

    /* 6. Tabel responsif di HP (tidak merusak layout halaman) */
    table {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    @media (min-width: 768px) {
        table {
            display: table;
        }
    }

    /* 7. Rapikan padding & ukuran tombol di layar HP */
    @media (max-width: 640px) {
        header {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }
        main {
            padding: 0.875rem !important;
        }
        .room-card, [data-room-status] {
            padding: 0.75rem !important;
        }
        .room-card select, [data-room-status] select {
            font-size: 12px !important;
            padding: 0.4rem 0.5rem !important;
        }
    }
</style>
</head>
<body class="min-h-screen bg-[#070b14] text-white flex flex-col font-sans antialiased">
<!-- PMS Global Loading Screen -->
<div id="pms-loader" style="position:fixed;inset:0;z-index:99999;background:#070b14;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;transition:opacity 0.45s ease,visibility 0.45s ease;">
    <img src="/images/logo-hms.png" alt="Logo Poljan" style="width:76px;height:76px;object-fit:contain;animation:pmsPulse 1.6s ease-in-out infinite;">
    <div style="text-align:center;font-family:ui-sans-serif,system-ui,sans-serif;">
        <div style="font-size:18px;font-weight:800;letter-spacing:0.08em;color:#ffffff;">PMS</div>
        <div style="font-size:11px;font-weight:500;color:#6ee7b7;margin-top:2px;">Room Division Prodi Perhotelan</div>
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
                    <div class="text-[11px] font-medium text-emerald-200 truncate">Room Division Prodi Perhotelan</div>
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
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 flex flex-col items-center justify-center px-6 py-12">
        <div class="text-center mb-10">
            <img id="pms-center-logo" src="/images/logo-hms.png" alt="Logo Poljan" class="w-24 h-24 mx-auto mb-4 object-contain drop-shadow-lg">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Select Department</h1>
            <p class="text-sm text-slate-400 mt-2">Silakan pilih ruang kerja Front Office atau Housekeeping.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-3xl">
            {{-- Kartu Front Office --}}
            <a href="{{ route('fo.index') }}" class="group bg-white text-slate-900 rounded-3xl p-8 shadow-xl border border-slate-100 hover:-translate-y-1 hover:shadow-2xl transition-all duration-200 flex flex-col items-center text-center">
                <div class="text-2xl font-extrabold text-slate-900 mb-2">Front Office</div>
                <p class="text-xs text-slate-500 mb-6">Visual Room Rack, Reservation, In-House &amp; FO Cashier</p>
                <span class="px-6 py-2.5 rounded-xl bg-[#065f46] group-hover:bg-[#047857] text-white text-sm font-bold transition shadow-sm">
                    Enter Front Office
                </span>
            </a>

            {{-- Kartu Housekeeping --}}
            <a href="{{ route('hk.index') }}" class="group bg-white text-slate-900 rounded-3xl p-8 shadow-xl border border-slate-100 hover:-translate-y-1 hover:shadow-2xl transition-all duration-200 flex flex-col items-center text-center">
                <div class="text-2xl font-extrabold text-slate-900 mb-2">Housekeeping</div>
                <p class="text-xs text-slate-500 mb-6">Room Status Board &amp; Pengaturan Status Rooms</p>
                <span class="px-6 py-2.5 rounded-xl bg-slate-900 group-hover:bg-slate-800 text-white text-sm font-bold transition shadow-sm">
                    Enter Housekeeping
                </span>
            </a>
        </div>
    </main>

</body>
</html>