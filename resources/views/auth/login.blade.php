<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <meta charset="UTF-8">
    
    <title>Login — PMS Room Division Prodi Perhotelan</title>
    <script src="https://cdn.tailwindcss.com"></script>
<link rel="icon" type="image/png" href="/images/logo-hms.png">
<link rel="apple-touch-icon" href="/images/logo-hms.png">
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
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">
<!-- PMS Global Loading Screen -->
<div id="pms-loader" style="position:fixed;inset:0;z-index:99999;background:#070b14;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;transition:opacity 0.45s ease,visibility 0.45s ease;">
    <img src="/images/logo-hms.png" alt="Logo Poljan" style="width:76px;height:76px;object-fit:contain;animation:pmsPulse 1.6s ease-in-out infinite;">
    <div style="text-align:center;font-family:ui-sans-serif,system-ui,sans-serif;">
        <div style="font-size:18px;font-weight:800;letter-spacing:0.08em;color:#ffffff;">PMS</div>
        <div style="font-size:12px;font-weight:700;color:#6ee7b7;margin-top:2px;">Property Management System</div>
        <div style="font-size:10px;font-weight:500;color:#a7f3d0;margin-top:1px;">Room Division Prodi Perhotelan</div>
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
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-800/40">
        <div class="bg-slate-900 text-center px-6 py-7">
            <img src="/images/logo-hms.png" alt="Logo Poljan" class="w-20 h-20 mx-auto mb-3 object-contain drop-shadow-md">
<h1 class="text-2xl font-black tracking-wide text-white">PMS</h1>
            <p class="text-xs font-bold text-emerald-300 mt-1">Property Management System</p>
            <p class="text-[11px] font-medium text-emerald-200/90 mt-0.5">Room Division Prodi Perhotelan</p>
        </div>

        <form action="{{ route('login.post', [], false) }}" method="POST" class="p-6 space-y-4">
            @csrf

            @if($errors->any())
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Email or Student ID</label>
                <input type="text" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="Enter email or Student ID"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                    placeholder="Enter password"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <span>Remember me</span>
            </label>

            <button type="submit"
                class="w-full py-3 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm transition shadow-sm">
                Sign In to PMS
            </button>

            <p class="text-center text-xs text-slate-500 pt-2">
                Don't have an account?
                <a href="{{ route('register', [], false) }}" class="font-extrabold text-emerald-800 hover:underline">Register New Account</a>
            </p>
        </form>
            <div class="mt-4 pt-4 border-t border-slate-200 text-center">
                <a href="{{ route('attendance.public') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-300 text-amber-900 font-bold py-2.5 px-4 text-xs transition">
                    Instructor Attendance (No Login)
                </a>
            </div>

    </div>
</body>
</html>