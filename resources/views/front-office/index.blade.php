<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <meta charset="UTF-8">
    
    <title>Front Office — PMS Room Division Prodi Perhotelan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <script src="https://cdn.tailwindcss.com">function setLecturerPreset(totalMins) {
    const h = Math.floor(totalMins / 60);
    const m = totalMins % 60;
    document.getElementById('lec-dur-hours').value = h;
    document.getElementById('lec-dur-mins').value = m;
    updateLecturerDurPreview();
}

function updateLecturerDurPreview() {
    const h = parseInt(document.getElementById('lec-dur-hours')?.value || 0, 10);
    const m = parseInt(document.getElementById('lec-dur-mins')?.value || 0, 10);
    const total = (h * 60) + m;
    const prev = document.getElementById('lec-dur-preview');
    if (prev) {
        if (total <= 0) {
            prev.textContent = '0 Menit';
        } else if (h > 0 && m > 0) {
            prev.textContent = `${total} Menit (${h} hrs ${m} Menit)`;
        } else if (h > 0) {
            prev.textContent = `${total} Menit (${h} hrs)`;
        } else {
            prev.textContent = `${total} Menit`;
        }
    }
}

function syncLecturerDurationFromTimes() {
    const inVal = document.getElementById('lec-checkin-time')?.value;
    const outVal = document.getElementById('lec-checkout-time')?.value;
    if (!inVal || !outVal) return;
    const [ih, im] = inVal.split(':').map(Number);
    const [oh, om] = outVal.split(':').map(Number);
    let diff = (oh * 60 + om) - (ih * 60 + im);
    if (diff < 0) diff += 1440;
    if (diff > 0) {
        setLecturerPreset(diff);
    }
}
function setLecturerPreset(totalMins) {
    const h = Math.floor(totalMins / 60);
    const m = totalMins % 60;
    document.getElementById('lec-dur-hours').value = h;
    document.getElementById('lec-dur-mins').value = m;
    updateLecturerDurPreview(true);
}

function updateLecturerDurPreview(autoFillOut = false) {
    const h = parseInt(document.getElementById('lec-dur-hours')?.value || 0, 10);
    const m = parseInt(document.getElementById('lec-dur-mins')?.value || 0, 10);
    const total = (h * 60) + m;
    const prev = document.getElementById('lec-dur-preview');
    if (prev) {
        if (total <= 0) {
            prev.textContent = '0 Menit';
        } else if (h > 0 && m > 0) {
            prev.textContent = `${h} hrs ${m} Menit (${total} Menit)`;
        } else if (h > 0) {
            prev.textContent = `${h} hrs (${total} Menit)`;
        } else {
            prev.textContent = `${total} Menit`;
        }
    }
    if (autoFillOut && total > 0) {
        syncEndTimeFromDuration();
    }
}

function syncEndTimeFromDuration() {
    const inVal = document.getElementById('lec-checkin-time')?.value;
    const outEl = document.getElementById('lec-checkout-time');
    if (!inVal || !outEl) return;
    const h = parseInt(document.getElementById('lec-dur-hours')?.value || 0, 10);
    const m = parseInt(document.getElementById('lec-dur-mins')?.value || 0, 10);
    const total = (h * 60) + m;
    if (total <= 0) return;
    const [ih, im] = inVal.split(':').map(Number);
    const endTotal = ((ih * 60) + im + total) % 1440;
    const eh = String(Math.floor(endTotal / 60)).padStart(2, '0');
    const em = String(endTotal % 60).padStart(2, '0');
    outEl.value = `${eh}:${em}`;
}

function syncLecturerDurationFromTimes() {
    const inVal = document.getElementById('lec-checkin-time')?.value;
    const outVal = document.getElementById('lec-checkout-time')?.value;
    if (!inVal || !outVal) return;
    const [ih, im] = inVal.split(':').map(Number);
    const [oh, om] = outVal.split(':').map(Number);
    let diff = (oh * 60 + om) - (ih * 60 + im);
    if (diff < 0) diff += 1440;
    if (diff > 0) {
        const h = Math.floor(diff / 60);
        const m = diff % 60;
        document.getElementById('lec-dur-hours').value = h;
        document.getElementById('lec-dur-mins').value = m;
        updateLecturerDurPreview(false);
    }
}

setInterval(() => {
    document.querySelectorAll('[data-realtime-start]').forEach(el => {
        const start = new Date(el.getAttribute('data-realtime-start'));
        if (isNaN(start.getTime())) return;
        const diffSec = Math.max(0, Math.floor((Date.now() - start.getTime()) / 1000));
        const hrs = Math.floor(diffSec / 3600);
        const mins = Math.floor((diffSec % 3600) / 60);
        const secs = diffSec % 60;
        el.textContent = `⏱️ Berjalan realtime: ${hrs > 0 ? hrs + ' hrs ' : ''}${mins} menit ${secs} detik`;
    });
}, 1000);
</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media (min-width: 1024px) {
            #sidebar.is-minimized { width: 5rem; }
            #sidebar.is-minimized .sidebar-label,
            #sidebar.is-minimized .sidebar-badge,
            #sidebar.is-minimized .sidebar-section-title,
            #sidebar.is-minimized .sidebar-info-box { display: none; }
            #sidebar.is-minimized .sidebar-header { justify-content: center; padding-left: 0.75rem; padding-right: 0.75rem; }
            #sidebar.is-minimized .nav-btn { justify-content: center; padding-left: 0; padding-right: 0; }
            #sidebar.is-minimized .reset-btn-text { display: none; }
        }
        @keyframes hmsPulseGlow {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 8px rgba(234, 179, 8, 0.35)); }
            50% { transform: scale(1.08); filter: drop-shadow(0 0 22px rgba(234, 179, 8, 0.8)); }
        }
        .hms-logo-pulse { animation: hmsPulseGlow 1.5s ease-in-out infinite; }
    @keyframes hmsPoljanZoom {
    0%, 100% { transform: scale(0.95); filter: drop-shadow(0 8px 20px rgba(251, 191, 36, 0.25)); }
    50% { transform: scale(1.16); filter: drop-shadow(0 14px 32px rgba(251, 191, 36, 0.55)); }
}
.hms-logo-pulse {
    width: 9.5rem !important;
    height: 9.5rem !important;
    animation: hmsPoljanZoom 1.45s ease-in-out infinite !important;
}
</style>
<style>
    #hms-global-loader:not(.hidden) {
        position: fixed !important;
        inset: 0 !important;
        width: 100vw !important;
        width: 100dvw !important;
        height: 100vh !important;
        height: 100dvh !important;
        margin: 0 !important;
        padding: 1.5rem !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        box-sizing: border-box !important;
    }
    #hms-global-loader.hidden {
        display: none !important;
        pointer-events: none !important;
    }
    #hms-global-loader.opacity-0 {
        pointer-events: none !important;
    }
</style>
<style id="pms-fo-isolation">
    @if(!in_array(auth()->user()->role, ['admin', 'master'], true)) #app-sidebar [data-group="modul-hk"] { display: none !important; } @endif
</style>
<style id="pms-fo-clean-v2">
    /* Sembunyikan opsi Corporate/Group di Booking Source */
    #tab-reservation input[value*="corporate" i],
    #tab-reservation input[value*="group" i],
    #tab-reservation label:has(input[value*="corporate" i]),
    #tab-reservation label:has(input[value*="group" i]) {
        display: none !important;
    }
    /* Ubah label placeholder input harga manual */
    #custom-room-rate::placeholder { color: #64748b; }
</style>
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

<style id="pms-sticky-sidebar">
    /* Desktop: Sidebar FIXED penuh 100vh dari atas sampai bawah, diam 100% */
    @media (min-width: 1024px) {
        aside,
        #sidebar,
        .sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 260px !important;
            height: 100vh !important;
            max-height: 100vh !important;
            overflow-y: auto !important;
            z-index: 40 !important;
            margin: 0 !important;
        }
        /* Geser konten kanan agar tidak tertutup sidebar */
        main,
        .main-content,
        #main-content,
        header {
            margin-left: 260px !important;
            width: calc(100% - 260px) !important;
            max-width: calc(100% - 260px) !important;
        }
    }
</style>
<script>
@if(!auth()->user()->isMaster())
if (new URLSearchParams(window.location.search).get('tab') === 'master-data' || window.location.hash === '#master-data') { window.location.replace('/'); }
@endif
</script>
</head>
<body class="bg-stone-100 text-slate-800 antialiased">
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

{{-- FLOATING EMBLEM LOADING SCREEN (TANPA KOTAK FRAME) --}}
<div id="hms-global-loader" class="fixed inset-0 z-[100] flex flex-col items-center justify-center text-center bg-slate-950/60 backdrop-blur-xs transition-opacity duration-200">@if("{{ asset('images/logo-hms.png') }}" !== "")
        <img src="{{ asset('images/logo-hms.png') }}" alt="HMS Logo" style="display:block;margin:0 auto;transform-origin:center center;" class="mx-auto block w-32 h-32 sm:w-36 sm:h-36 md:w-44 md:h-44 object-contain hms-logo-pulse">
    @endif
    <div id="hms-loader-title" class="mt-3 w-full text-center text-xs font-extrabold tracking-wider uppercase text-amber-300 drop-shadow">Memuat Sistem HMS...</div>
</div>

<div id="mobileOverlay" onclick="window.handleSidebarToggle()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

<div class="min-h-screen flex">{{-- SIDEBAR NAVIGASI --}}
                <aside id="app-sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-72 bg-emerald-900 text-white flex flex-col justify-between transition-all duration-200 -translate-x-full lg:translate-x-0 overflow-y-auto shrink-0 shadow-xl"><div><div class="p-4 border-b border-emerald-800 flex items-center justify-between gap-2"><a href="{{ route('fo.index') }}#dashboard" class="flex items-center gap-3 overflow-hidden"><div class="w-10 h-10 rounded-xl bg-white/95 p-1 flex items-center justify-center shrink-0 shadow-xs"><img src="{{ asset('images/logo-hms.png') }}" alt="Logo Poljan" class="w-full h-full object-contain">
                    </div>
                    <div class="sidebar-label whitespace-nowrap"><div class="font-extrabold text-white leading-tight">PMS</div>
                        <div class="text-[11px] text-amber-300 font-medium">Room Division Prodi Perhotelan</div>
                    </div>
                </a>
                <button type="button" onclick="window.handleSidebarToggle()" class="lg:hidden text-emerald-200 hover:text-white p-1">✕</button>
            </div>

            <div class="px-3 pt-2.5 pb-1 flex items-center justify-between"><span class="sidebar-label text-[10px] font-bold uppercase tracking-widest text-emerald-300/60">INTEGRATED NAVIGATION</span>
                <button type="button" onclick="window.toggleDesktopSidebarMini()" title="Perkecil / Perlebar Sidebar" class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-950/60 text-emerald-200 hover:bg-emerald-700 hover:text-white transition mx-auto lg:mx-0"><svg id="sidebar-collapse-icon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </button>
            </div>

            <nav class="p-3 pt-1 space-y-2 text-sm">
                {{-- 1. BERANDA & INSTRUCTOR ATTENDANCE (STANDALONE) --}}
                <div class="space-y-1"><button type="button" onclick="switchTab('dashboard')" data-tab="dashboard" title="Dashboard" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition text-left bg-emerald-700 text-white shadow-sm"><span class="sidebar-label flex-1 truncate">Dashboard</span></button>
                    </div>
                {{-- 2. Front Office --}}
                <div class="sidebar-group pt-1.5 border-t border-emerald-800/70" data-group="modul-fo"><button type="button" onclick="toggleSidebarGroup('modul-fo', this)" title="Front Office" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-wider text-emerald-200 bg-emerald-950/40 border border-emerald-800/80 hover:bg-emerald-800/70 transition"><span class="sidebar-label truncate">Front Office</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto"></span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items mt-1.5 space-y-1 {{ in_array(auth()->user()->role, ['admin', 'master']) ? '' : 'hidden' }}"><button type="button" onclick="switchTab('room-rack')" data-tab="room-rack" title="Room Available" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Room Available</span><span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $stats['vacant_clean'] }}/{{ $stats['total_rooms'] }}</span></button>
                        <button type="button" onclick="switchTab('reservation')" data-tab="reservation" title="Reservation" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Reservation</span></button>
                        <button type="button" onclick="switchTab('inhouse')" data-tab="inhouse" title="In-House" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">In-House</span><span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $reservations->count() }}</span></button>
                        <button type="button" onclick="switchTab('guest-list')" data-tab="guest-list" title="Guest List" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Guest List</span><span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $guests->count() }}</span></button>
                    </div>
                </div>

                {{-- 3. FO CASHIER --}}
                <div class="sidebar-group pt-1.5 border-t border-emerald-800/70" data-group="kasir-settlement"><button type="button" onclick="toggleSidebarGroup('kasir-settlement', this)" title="FO Cashier" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-wider text-emerald-200 bg-emerald-950/40 border border-emerald-800/80 hover:bg-emerald-800/70 transition"><span class="sidebar-label truncate">FO Cashier</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto"></span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items mt-1.5 space-y-1 {{ in_array(auth()->user()->role, ['admin', 'master']) ? '' : 'hidden' }}"><a href="{{ route('fo.payments.index') }}" title="FO Cashier & DSR" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">FO Cashier & DSR</span>
                        </a>
                        @if(in_array(auth()->user()->role, ['admin', 'master']))
                            
                        @endif
                        <a href="{{ route('fo.dsr.index') }}" title="Daily Sales Report (DSR)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Daily Sales Report (DSR)</span></a>
                        <button type="button" onclick="switchTab('reports')" data-tab="reports" title="Cash Report & CRM" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Cash Report & CRM</span></button>
                    </div>
                </div>

                {{-- 4. HOUSEKEEPING --}}
                <div class="sidebar-group pt-1.5 border-t border-emerald-800/70" data-group="modul-hk"><button type="button" onclick="toggleSidebarGroup('modul-hk', this)" title="HOUSEKEEPING" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-wider text-emerald-200 bg-emerald-950/40 border border-emerald-800/80 hover:bg-emerald-800/70 transition"><span class="sidebar-label truncate">HOUSEKEEPING</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto"></span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items mt-1.5 space-y-1 {{ in_array(auth()->user()->role, ['admin', 'master']) ? '' : 'hidden' }}">@if(in_array(auth()->user()->role, ['admin', 'master']))
                        <a href="{{ route('hk.index') }}#room-status" title="Room Status Board" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Room Status Board</span></a>
                        @endif
                    </div>
                </div>

                {{-- GUARD_MASTER_SIDEBAR --}}
                @if(in_array(auth()->user()->role, ['admin', 'master']))
                {{-- 5. MASTER DATA & ACCOUNTS --}}
                <div class="sidebar-group pt-1.5 border-t border-emerald-800/70" data-group="master-akun"><button type="button" onclick="toggleSidebarGroup('master-akun', this)" title="Master Data & Accounts" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-wider text-emerald-200 bg-emerald-950/40 border border-emerald-800/80 hover:bg-emerald-800/70 transition"><span class="sidebar-label truncate">Master Data & Accounts</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto"></span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items mt-1.5 space-y-1 {{ in_array(auth()->user()->role, ['admin', 'master']) ? '' : 'hidden' }}">
                        @if(in_array(auth()->user()->role, ['admin', 'master']))
<a href="{{ route('fo.users.index') }}" title="Manage Accounts & Import Excel" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Manage Accounts & Import Excel</span>
                            </a>
@endif
                    </div>
                </div>
                @endif
            </nav>
        </div>

        <div class="p-3.5 border-t border-emerald-800 space-y-2.5"><div class="sidebar-info-box bg-emerald-950/60 rounded-xl p-3 text-xs"><div class="font-bold text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-amber-300 font-semibold">FO</div>
            </div>

            <form action="{{ route('logout', [], false) }}" method="POST" data-no-ajax="true">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold bg-rose-500/20 text-rose-200 border border-rose-400/30 hover:bg-rose-500/30 transition flex items-center justify-center gap-1.5"><span></span>
                    <span class="reset-btn-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="flex-1 flex flex-col min-w-0"><header class="bg-white border-b border-slate-200 px-4 md:px-8 py-3.5 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3"><button onclick="window.handleSidebarToggle()" class="p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-emerald-50 transition">☰</button>
                <div><h1 id="pageTitle" class="text-base md:text-lg font-extrabold text-slate-900">Dashboard</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Front Office Management — PMS</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">@if(session('app_mode', 'professional') === 'practice')
                    
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-900 text-amber-300 border border-slate-700" title="Data utama terlindungi dari penghapusan dummy">Mode Profesional
                    </span>
                @endif
            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ auth()->user()->name }} (FO)
                </span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">{{ now()->format('d M Y') }}
                </span>
            </div>
        </header>

        <main class="p-4 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            @if(session('success'))
                <div data-hms-flash="1" class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-bold">✓ {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div data-hms-flash="1" class="p-3.5 rounded-2xl bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold">{{ $errors->first() }}
                </div>
            @endif

            {{-- ==================== 1. DASHBOARD UTAMA TERINTEGRASI ==================== --}}
            <section id="tab-dashboard" class="tab-panel space-y-6">
                {{-- Kartu KPI Utama --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5"><div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs"><div class="text-[11px] font-bold uppercase text-slate-400">Today's Settlement</div>
                        <div class="text-lg md:text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</div>
                        <div class="text-[11px] text-slate-500 mt-1">Auto-recorded from Folio</div>
                    </div>

                    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs"><div class="text-[11px] font-bold uppercase text-slate-400">Outstanding Balance</div>
                        <div class="text-lg md:text-2xl font-extrabold text-amber-600 mt-1">Rp {{ number_format($stats['outstanding_balance'], 0, ',', '.') }}</div>
                        <div class="text-[11px] text-slate-500 mt-1">From {{ $stats['inhouse_count'] }} In-House rooms</div>
                    </div>

                    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs"><div class="text-[11px] font-bold uppercase text-slate-400">Room Occupancy</div>
                        <div class="text-lg md:text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['occupied'] }} <span class="text-sm font-semibold text-slate-400">/ {{ $stats['total_rooms'] }} Rooms</span></div>
                        <div class="text-[11px] text-emerald-700 font-semibold mt-1">{{ $stats['vacant_clean'] }} Ready to Sell &bull; {{ $stats['vacant_dirty'] }} Dirty</div>
                    </div>

                    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs"><div class="text-[11px] font-bold uppercase text-slate-400">Active Instructor</div>
                        <div class="text-lg md:text-2xl font-extrabold text-indigo-700 mt-1">{{ $activeAttendances->count() }} <span class="text-sm font-semibold text-slate-400">Sessions</span></div>
                        <div class="text-[11px] text-slate-500 mt-1"><button onclick="switchTab('lecturer-attendance')" class="text-indigo-700 font-bold hover:underline">Manage Instructor Attendance →</button>
                        </div>
                    </div>
                </div>

                {{-- Status Dosen Mengajar & Daftar Tamu Active --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">{{-- Widget Dosen Mengajar --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3"><div class="flex items-center justify-between"><h2 class="text-sm font-extrabold text-slate-900">Active Instructor</h2>
                            <button onclick="switchTab('lecturer-attendance')" class="text-xs font-bold text-emerald-800 hover:underline">Check-In/Out</button>
                        </div>
                        @forelse($activeAttendances as $att)
                            <div class="p-3 rounded-xl bg-indigo-50/70 border border-indigo-200 space-y-1.5"><div class="flex items-center justify-between"><span class="text-xs font-extrabold text-indigo-950">{{ $att->displayName() }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white">LIVE</span>
                                </div>
                                <div class="text-xs font-semibold text-slate-700">{{ $att->course_name }} {{ $att->class_group ? '(' . $att->class_group . ')' : '' }}</div>
                                <div class="text-[11px] text-slate-500">Check-In: {{ $att->checked_in_at->format('H:i') }} WIB</div>
                            </div>
                        @empty
                            <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-slate-500">No instructor has checked in yet.
                            </div>
                        @endforelse
                    </div>

                    {{-- Widget Tamu Reservasi & In-House Terhubung --}}
                    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3"><div class="flex items-center justify-between"><h2 class="text-sm font-extrabold text-slate-900">Active Reservations & In-House Guests</h2>
                            <button onclick="switchTab('reservation')" class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-900">+ New Guest</button>
                        </div>

                        <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                                    <tr>
                                        <th class="p-2.5">Room & Guest</th>
                                        <th class="p-2.5">Stay Dates</th>
                                        <th class="p-2.5">Status</th>
                                        <th class="p-2.5 text-right">Balance</th>
                                        <th class="p-2.5 text-right">Quick Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($reservations as $res)
                                        <tr>
                                            <td class="p-2.5">
                                                <div class="font-extrabold text-slate-900">Room {{ $res->room->room_number }} &bull; {{ $res->guest->full_name }}</div>
                                                <div class="text-[11px] text-slate-500">{{ $res->booking_code }} ({{ $res->rate_plan }})</div>
                                            </td>
                                            <td class="p-2.5 text-slate-600">
                                                {{ \Carbon\Carbon::parse($res->check_in_date)->format('d/m') }} - {{ \Carbon\Carbon::parse($res->check_out_date)->format('d/m/Y') }}
                                            </td>
                                            <td class="p-2.5">
                                                @if($res->status === 'checked_in')
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">IN-HOUSE</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">RESERVED</span>
                                                @endif
                                            </td>
                                            <td class="p-2.5 text-right font-extrabold {{ $res->balance > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                                Rp {{ number_format(max(0, $res->balance), 0, ',', '.') }}
                                            </td>
                                            <td class="p-2.5 text-right">
                                                @if($res->status === 'reserved')
                                                    <form action="{{ route('fo.reservations.checkin', $res, false) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white font-bold hover:bg-emerald-800">Check-In</button>
                                                    </form>
                                                @else
                                                    <button onclick="switchTab('inhouse')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-bold hover:bg-slate-200">Folio / Out</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="p-6 text-center text-slate-400">No reserved or in-house guests yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Transaksi Pelunasan Terbaru di Dashboard --}}
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3"><div class="flex items-center justify-between"><h2 class="text-sm font-extrabold text-slate-900">Recent Settlements & Payments</h2>
                                        <a href="{{ route('fo.payments.index') }}" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="flex items-center gap-3"><span class="sidebar-label whitespace-nowrap">FO Cashier & DSR</span>
                    </span>
                    
                </a>

                
                @if(in_array(auth()->user()->role, ['admin', 'master']))
                    
                @endif

                <button onclick="switchTab('reports')" class="text-xs font-bold text-emerald-800 hover:underline">View Full Report →</button>
                    </div>
                    <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                                <tr>
                                    <th class="p-2.5">Time</th>
                                    <th class="p-2.5">Room & Guest</th>
                                    <th class="p-2.5">Payment Description</th>
                                    <th class="p-2.5">Method</th>
                                    <th class="p-2.5 text-right">Amount Paid</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($filteredPayments->take(5) as $pay)
                                    <tr>
                                        <td class="p-2.5 text-slate-500">{{ $pay->created_at->format('d/m H:i') }}</td>
                                        <td class="p-2.5 font-bold text-slate-800">
                                            Room {{ $pay->reservation?->room?->room_number ?? '-' }} — {{ $pay->reservation?->guest?->full_name ?? 'Guest' }}
                                        </td>
                                        <td class="p-2.5 text-slate-600">{{ $pay->description }}</td>
                                        <td class="p-2.5 uppercase font-bold text-slate-700">{{ $pay->payment_method }}</td>
                                        <td class="p-2.5 text-right font-extrabold text-emerald-700">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-4 text-center text-slate-400">No settlement transactions on this date.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- ==================== 2. PRESENSI MENGAJAR DOSEN (CHECK-IN / CHECK-OUT) ==================== --}}
                        <section id="tab-lecturer-attendance" class="tab-panel hidden space-y-6">
                @php
                    $sCarbon = \Carbon\Carbon::parse($attStartDate ?? today()->startOfMonth()->toDateString());
                    $eCarbon = \Carbon\Carbon::parse($attEndDate ?? today()->endOfMonth()->toDateString());
                    $spanDays = max(1, (int) $sCarbon->diffInDays($eCarbon) + 1);
                    $prevStart = $sCarbon->copy()->subDays($spanDays)->toDateString();
                    $prevEnd = $eCarbon->copy()->subDays($spanDays)->toDateString();
                    $nextStart = $sCarbon->copy()->addDays($spanDays)->toDateString();
                    $nextEnd = $eCarbon->copy()->addDays($spanDays)->toDateString();

                    $recapHours = intdiv((int) ($attendanceRecap['total_minutes'] ?? 0), 60);
                    $recapMins = ((int) ($attendanceRecap['total_minutes'] ?? 0)) % 60;
                @endphp

                                {{-- LIVE MONITOR REAL-TIME: DOSEN SEDANG MENGAJAR (BELUM CHECK-OUT) --}}
                <div class="bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 text-white rounded-2xl p-5 border border-emerald-700/60 shadow-md"><div class="flex flex-wrap items-center justify-between gap-3 mb-4"><div class="flex items-center gap-3"><span class="relative flex h-3.5 w-3.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-amber-400"></span>
                            </span>
                            <div><h2 class="text-sm sm:text-base font-extrabold tracking-tight flex items-center gap-2"><span>📡 LIVE MONITOR: Active Instructors (Not Checked Out)</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-amber-400 text-slate-950">{{ $activeAttendances->count() }} Active
                                    </span>
                                </h2>
                                <p class="text-[11px] text-emerald-200/80">Timer runs automatically in real-time. Click <strong>Check-Out Now</strong> when the instructor finishes teaching (final & locked).</p>
                            </div>
                        </div>
                        <div class="text-xs font-mono font-bold px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-amber-300" id="live-monitor-clock">{{ now()->format('H:i:s') }} WIB
                        </div>
                    </div>

                    @if($activeAttendances->isEmpty())
                        <div class="rounded-xl bg-white/5 border border-dashed border-emerald-700/70 p-4 text-center text-xs text-emerald-200/80">All instructor sessions today have checked out. No instructor is currently teaching.
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">@foreach($activeAttendances as $act)
                                <div class="rounded-xl bg-white/10 backdrop-blur-xs border border-amber-400/40 p-3.5 flex flex-col justify-between gap-3"><div><div class="flex items-start justify-between gap-2"><div class="font-extrabold text-sm text-white leading-snug">{{ $act->displayName() }}</div>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400/20 text-amber-300 border border-amber-400/40 shrink-0">🟡 Masih Mengajar
                                            </span>
                                        </div>
                                        <div class="text-xs text-emerald-200 font-semibold mt-1">{{ $act->course_name }}</div>
                                        <div class="text-[11px] text-slate-300 mt-0.5">@if($act->study_program) {{ $act->study_program }} &bull; @endif
                                            @if($act->class_group) Class {{ $act->class_group }} &bull; @endif
                                            Check-In: <strong class="text-white">{{ $act->checked_in_at?->format('H:i') }}</strong>
                                        </div>
                                        <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-950/70 border border-emerald-600/50 text-[11px] font-mono font-bold text-amber-300 live-stopwatch"
                                             data-start-ts="{{ $act->checked_in_at?->timestamp ?? now()->timestamp }}">
                                            ⏱️ Berjalan: <span class="sw-text">menghitung...</span>
                                        </div>
                                    </div>

                                    <form action="{{ route('fo.lecturer.checkout', $act, false) }}" method="POST" data-no-ajax="true"
                                          data-confirm-checkout="Confirm final Check-Out for {{ addslashes($act->displayName()) }}? Checked-out sessions are final and cannot be reopened."
                                          class="pt-2.5 border-t border-white/15 flex items-center justify-between gap-2">
                                        @csrf
                                        <input type="time" name="check_out_time" value="{{ now()->format('H:i') }}" class="rounded-lg bg-slate-900 border border-slate-600 text-white px-2 py-1 text-xs font-bold">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-extrabold text-xs shadow-xs transition cursor-pointer">⏹ Check-Out Sekarang
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">{{-- KIRI (5 KOLOM): FORM Attendance Input & Teaching Status DOSEN --}}
                    <div class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4"><div class="border-b border-slate-100 pb-3"><h2 class="text-base font-extrabold text-slate-900">Attendance Input & Teaching Status</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Record live session Check-In or recap instructor attendance</p>
                        </div>

                        <form action="{{ route('fo.lecturer.checkin', [], false) }}" method="POST" class="space-y-3.5" id="lecturer-form" data-no-ajax="true">
                            @csrf
                            <input type="hidden" name="submit_mode" id="lec-submit-mode" value="checkin">

                            {{-- STATUS KEHADIRAN MENGAJAR --}}
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5"><label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Instructor Attendance Status *</label>
                                <div class="grid grid-cols-2 gap-1.5 text-xs"><label class="flex items-center gap-2 p-2 rounded-lg border border-emerald-300 bg-emerald-50 font-bold text-emerald-950 cursor-pointer"><input type="radio" name="teaching_status" value="mengajar" checked onchange="toggleTeachingFields(this.value)" class="accent-emerald-700">
                                        <span>Present</span>
                                    </label>
                                    <label class="flex items-center gap-2 p-2 rounded-lg border border-rose-200 bg-white hover:bg-rose-50 font-bold text-rose-800 cursor-pointer"><input type="radio" name="teaching_status" value="tidak_mengajar" onchange="toggleTeachingFields(this.value)" class="accent-rose-600">
                                        <span>Absent</span>
                                    </label>
                                    <label class="flex items-center gap-2 p-2 rounded-lg border border-amber-200 bg-white hover:bg-amber-50 font-bold text-amber-900 cursor-pointer"><input type="radio" name="teaching_status" value="izin" onchange="toggleTeachingFields(this.value)" class="accent-amber-600">
                                        <span>Leave / Duty</span>
                                    </label>
                                    <label class="flex items-center gap-2 p-2 rounded-lg border border-indigo-200 bg-white hover:bg-indigo-50 font-bold text-indigo-900 cursor-pointer"><input type="radio" name="teaching_status" value="digantikan" onchange="toggleTeachingFields(this.value)" class="accent-indigo-600">
                                        <span>Substituted</span>
                                    </label>
                                </div>
                            </div>

                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Select from Instructor List (Optional)</label>
                                <select name="user_id" onchange="if(this.selectedIndex>0){ document.getElementById('lec-name-inp').value = this.options[this.selectedIndex].dataset.name; }" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold bg-slate-50 focus:bg-white">
                                    <option value="">-- Select instructor account or type manually --</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}" data-name="{{ $u->name }}">{{ $u->name }} ({{ strtoupper($u->role) }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-700 mb-1">Instructor Name *</label>
                                    <input type="text" id="lec-name-inp" name="lecturer_name" required placeholder="Enter instructor full name & title" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                                </div>
                                <div><label class="block text-xs font-bold text-slate-700 mb-1">Study Program *</label>
                                    <input type="text" name="study_program" required list="prodi-list" placeholder="Select or type study program" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                                    <datalist id="prodi-list">
                                        <option value="Perhotelan">
                                        <option value="Perbankan">
                                        <option value="Akuntansi">
                                        <option value="Administrasi Perkantoran">
                                        <option value="Teknologi Komputer">
                                    </datalist>
                                </div>
                            </div>

                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Course / Practical Session *</label>
                                <input type="text" name="course_name" required placeholder="Enter course name or practical session" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                            </div>

                            <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-700 mb-1">Class / Shift</label>
                                    <input type="text" name="class_group" placeholder="Enter class name or shift" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                                </div>
                                <div><label class="block text-xs font-bold text-slate-700 mb-1">Semester</label>
                                    <select name="semester" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                                        <option value="">-- Select Semester --</option>
                                        @for($s = 1; $s <= 8; $s++)
                                            <option value="Semester {{ $s }}">Semester {{ $s }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            {{-- Teaching Date & Time --}}
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5"><div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Teaching Date & Time</div>
                                <div class="grid grid-cols-3 gap-2"><div><label class="block text-[10px] font-bold text-slate-600 mb-1">Date *</label>
                                        <input type="date" name="teaching_date" value="{{ today()->format('Y-m-d') }}" required class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-xs font-bold">
                                    </div>
                                    <div><label class="block text-[10px] font-bold text-slate-600 mb-1">Start Time *</label>
                                        <input type="time" name="check_in_time" value="{{ now()->format('H:i') }}" required class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-xs font-bold">
                                    </div>
                                    <div id="wrap-checkout-time"><label class="block text-[10px] font-bold text-slate-600 mb-1">End Time</label>
                                        <input type="time" name="check_out_time" class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-xs font-bold">
                                    </div>
                                </div>

                                <div id="wrap-manual-duration" class="grid grid-cols-2 gap-2 pt-1"><div><label class="block text-[10px] font-bold text-slate-600 mb-1">Manual Duration (Hours)</label>
                                        <input type="number" name="duration_hours" min="0" max="24" placeholder="0" class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-bold">
                                    </div>
                                    <div><label class="block text-[10px] font-bold text-slate-600 mb-1">Manual Duration (Minutes)</label>
                                        <input type="number" name="duration_minutes" min="0" max="1440" placeholder="0" class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-bold">
                                    </div>
                                </div>
                            </div>

                            <div><label class="block text-xs font-bold text-slate-700 mb-1">Notes / Remarks (Leave Reason / Substitute)</label>
                                <input type="text" name="notes" placeholder="Topic notes or absence remarks" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">
                            </div>

                            {{-- 2 TOMBOL AKSI JELAS: CHECK-IN BERLANGSUNG VS SIMPAN REKAP SELESAI --}}
                                                        <div class="pt-1"><button type="submit" id="btn-checkin-live"
                                    onclick="document.getElementById('lec-submit-mode').value='checkin'"
                                    class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2 cursor-pointer"><span>▶</span>
                                    <span>Check-In (Start Session)</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- KANAN (7 KOLOM): PAPAN DOSEN MENGAJAR HARI INI (MULTI-DOSEN 1-KLIK CHECK-OUT) + REKAPITULASI --}}
                    <div class="lg:col-span-7 space-y-6">{{-- 2. NAVIGASI MAJU / MUNDUR RENTANG TANGGAL & REKAPITULASI MENGAJAR --}}
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4"><div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3"><div><h3 class="text-sm font-extrabold text-slate-900">Instructor Attendance Recap & List</h3>
                                    <p class="text-[11px] text-slate-500">Period: <strong>{{ $sCarbon->format('d M Y') }}</strong> to <strong>{{ $eCarbon->format('d M Y') }}</strong> ({{ $spanDays }} days)</p>
                                </div>

                                {{-- TOMBOL MUNDUR / HARI INI / BULAN INI / MAJU --}}
                                <div class="flex flex-wrap items-center gap-1.5 text-xs"><a href="{{ route('fo.index', ['tab' => 'lecturer-attendance', 'att_start' => $prevStart, 'att_end' => $prevEnd]) }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-extrabold transition" title="Prev {{ $spanDays }} hari">
                                        ◀ Prev
                                    </a>
                                    <a href="{{ route('fo.index', ['tab' => 'lecturer-attendance', 'att_start' => today()->toDateString(), 'att_end' => today()->toDateString()]) }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-900 font-bold transition">
                                        Today
                                    </a>
                                    <a href="{{ route('fo.index', ['tab' => 'lecturer-attendance', 'att_start' => today()->startOfMonth()->toDateString(), 'att_end' => today()->endOfMonth()->toDateString()]) }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-900 font-bold transition">
                                        This Month
                                    </a>
                                    <a href="{{ route('fo.index', ['tab' => 'lecturer-attendance', 'att_start' => $nextStart, 'att_end' => $nextEnd]) }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-extrabold transition" title="Next {{ $spanDays }} hari">
                                        Next ▶
                                    </a>
                                </div>
                            </div>

                            {{-- FORM PILIH RENTANG TANGGAL CUSTOM --}}
                            <form method="GET" action="{{ route('fo.index', [], false) }}" class="flex flex-wrap items-end gap-2 bg-slate-50 p-3 rounded-xl border border-slate-200">
                                <input type="hidden" name="tab" value="lecturer-attendance">
                                <div><label class="block text-[10px] font-bold text-slate-500 mb-0.5">From Date</label>
                                    <input type="date" name="att_start" value="{{ $attStartDate }}" class="border border-slate-300 bg-white rounded-lg px-2.5 py-1 text-xs font-bold">
                                </div>
                                <div><label class="block text-[10px] font-bold text-slate-500 mb-0.5">To Date</label>
                                    <input type="date" name="att_end" value="{{ $attEndDate }}" class="border border-slate-300 bg-white rounded-lg px-2.5 py-1 text-xs font-bold">
                                </div>
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs">Apply Range
                                </button>
                            </form>

                            {{-- KARTU RINGKASAN REKAPITULASI --}}
                            <div class="grid grid-cols-3 gap-2.5"><div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200"><div class="text-[10px] font-bold uppercase text-emerald-700">Present</div>
                                    <div class="text-lg font-black text-emerald-950">{{ $attendanceRecap['mengajar_count'] ?? 0 }} <span class="text-xs font-bold">Sessions</span></div>
                                    <div class="text-[10px] font-semibold text-emerald-800">{{ $recapHours }}j {{ $recapMins }}m total</div>
                                </div>
                                <div class="p-3 rounded-xl bg-red-50/80 border border-red-200"><div class="text-[10px] font-bold uppercase text-rose-700">Absent</div>
                                    <div class="text-lg font-black text-rose-900">{{ $attendanceRecap['tidak_mengajar_count'] ?? 0 }} <span class="text-xs font-bold">Sessions</span></div>
                                    <div class="text-[10px] font-semibold text-rose-700">No class held</div>
                                </div>
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200"><div class="text-[10px] font-bold uppercase text-amber-800">Leave / Substituted</div>
                                    <div class="text-lg font-black text-amber-950">{{ $attendanceRecap['izin_count'] ?? 0 }} <span class="text-xs font-bold">Sessions</span></div>
                                    <div class="text-[10px] font-semibold text-amber-800">Reason recorded</div>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-900 text-white"><div class="text-[10px] font-bold uppercase text-amber-300">Attendance Rate</div>
                                    <div class="text-lg font-black text-white">{{ $attendanceRecap['attendance_rate'] ?? 0 }}%</div>
                                    <div class="text-[10px] text-slate-300">From {{ $attendanceRecap['total_records'] ?? 0 }} records</div>
                                </div>
                            </div>

                            {{-- TABEL LOG PRESENSI --}}
                            <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                                        <tr>
                                            <th class="p-2.5">Instructor & Program</th>
                                            <th class="p-2.5">Course & Class</th>
                                            <th class="p-2.5">Status</th>
                                            <th class="p-2.5">Date & Time</th>
                                            <th class="p-2.5">Duration</th>
                                            <th class="p-2.5 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse($attendanceHistory as $att)
                                            @php
                                                $st = $att->teaching_status ?? 'mengajar';
                                                $isLive = ($st === 'mengajar' && !$att->checked_out_at);
                                                $badgeClass = match(true) {
                                                    $isLive => 'bg-emerald-600 text-white animate-pulse',
                                                    $st === 'tidak_mengajar' => 'bg-rose-100 text-rose-800',
                                                    $st === 'izin' => 'bg-amber-100 text-amber-900',
                                                    $st === 'digantikan' => 'bg-indigo-100 text-indigo-800',
                                                    default => 'bg-emerald-100 text-emerald-900',
                                                };
                                            @endphp
                                            <tr class="{{ $isLive ? 'bg-emerald-50/50' : '' }}">
                                                <td class="p-2.5">
                                                    <div class="font-extrabold text-slate-900">{{ $att->displayName() }}</div>
                                                    @if($att->study_program)
                                                        <div class="text-[10px] font-bold text-emerald-700">{{ $att->study_program }}</div>
                                                    @endif
                                                </td>
                                                <td class="p-2.5">
                                                    <div class="font-bold text-slate-800">{{ $att->course_name }}</div>
                                                    <div class="text-[10px] text-slate-500">@if($att->class_group) Class {{ $att->class_group }} @endif
                                                        @if($att->semester) &bull; {{ $att->semester }} @endif
                                                    </div>
                                                    @if($att->notes)
                                                        <div class="text-[10px] italic text-slate-500 mt-0.5">"{{ $att->notes }}"</div>
                                                    @endif
                                                </td>
                                                <td class="p-2.5">
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $badgeClass }}">{{ $isLive ? '🟡 Masih Mengajar' : (in_array($st, ['mengajar', 'selesai']) ? 'Completed' : $att->statusLabel()) }}
                                                    </span>
                                                </td>
                                                <td class="p-2.5 whitespace-nowrap">
                                                    <div class="font-bold text-slate-800">{{ $att->checked_in_at?->format('d/m/Y') }}</div>
                                                    @if(in_array($st, ['mengajar', 'selesai']))
                                                        <div class="text-[10px] text-slate-500">{{ $att->checked_in_at?->format('H:i') }} – {{ $att->checked_out_at ? $att->checked_out_at->format('H:i') : 'Aktif' }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="p-2.5 font-extrabold text-slate-700 whitespace-nowrap">
                                                    {{ in_array($st, ['mengajar', 'selesai']) ? $att->formatted_duration : '-' }}
                                                </td>
                                                <td class="p-2.5 text-right whitespace-nowrap">
                                                    <div class="inline-flex items-center justify-end gap-1">@if($isLive)
                                                            <form action="{{ route('fo.lecturer.checkout', $att, false) }}" method="POST" data-no-ajax="true" class="inline-flex items-center gap-1">
                                                                @csrf
                                                                <input type="time" name="check_out_time" value="{{ now()->format('H:i') }}" class="border border-slate-300 rounded px-1.5 py-0.5 text-[10px] font-bold">
                                                                <button type="submit" class="px-2 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[10px] font-extrabold">⏹ Check-Out
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-slate-100 text-slate-500 border border-slate-200 text-[10px] font-bold" title="Sessions telah selesai & dikunci">Done</span>
                                                        @endif
                                                        @if(in_array(auth()->user()->role, ['admin', 'master']))
                                                    <form action="{{ route('fo.lecturer.destroy', $att, false) }}" method="POST" data-no-ajax="true" class="inline">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[10px] font-bold" title="Delete record"></button>
                                                        </form>
                                                @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="p-6 text-center text-slate-400">No teaching attendance records found for this date range.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    function filterActiveLecturers(q) {
                        const term = (q || '').toLowerCase().trim();
                        document.querySelectorAll('.active-lecturer-card').forEach(card => {
                            const hay = card.dataset.search || '';
                            card.style.display = hay.includes(term) ? '' : 'none';
                        });
                    }

                    function toggleTeachingFields(status) {
                        const isTeaching = status === 'mengajar';
                        const btnLive = document.getElementById('btn-checkin-live');
                        const wrapOut = document.getElementById('wrap-checkout-time');
                        const wrapDur = document.getElementById('wrap-manual-duration');
                        if (btnLive) btnLive.style.display = isTeaching ? '' : 'none';
                        if (wrapOut) wrapOut.style.opacity = isTeaching ? '1' : '0.45';
                        if (wrapDur) wrapDur.style.opacity = isTeaching ? '1' : '0.45';
                    }
                </script>
            </section>

            {{-- ==================== 3. Room Available ==================== --}}
            <section id="tab-room-rack" class="tab-panel hidden space-y-4">
    @php
        $floors = $rooms->pluck('floor')->filter()->unique()->sort()->values();
    @endphp

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Room Available</h2>
            <p class="text-xs text-slate-500">Click a ready-to-sell room card for quick Reservation &amp; Check-In</p>
        </div>
        @if(in_array(auth()->user()->role, ['admin', 'master']))
            @if(auth()->user()->isMaster())
                <button onclick="switchTab('master-data')" class="px-3.5 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-900 transition shadow-xs">
                    + Manage / Add Rooms
                </button>
            @endif
        @endif
    </div>

    {{-- Filter Bar: Search, Floor, Bed, Per Page --}}
    <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs flex flex-wrap items-center gap-2.5">
        <div class="relative flex-1 min-w-[180px]">
            <input id="rack-search" type="text" oninput="filterRoomRack(1)" placeholder="Search room number, type, guest..."
                   class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-800 focus:bg-white focus:border-emerald-600 focus:outline-none transition">
        </div>

        <select id="rack-floor" onchange="filterRoomRack(1)"
                class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 focus:bg-white focus:border-emerald-600 focus:outline-none">
            <option value="">All Floors</option>
            @foreach($floors as $fl)
                <option value="{{ $fl }}">Floor {{ $fl }}</option>
            @endforeach
        </select>

        <select id="rack-bed" onchange="filterRoomRack(1)"
                class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 focus:bg-white focus:border-emerald-600 focus:outline-none">
            <option value="">All Beds</option>
            <option value="king">King Bed</option>
            <option value="twin">Twin Bed</option>
        </select>
        <span id="rack-count-info" class="text-[11px] font-bold text-slate-500 ml-auto px-2"></span>
    </div>

    {{-- Grid 5 Kolom (Kartu Kotak) --}}
    <div id="rack-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        @foreach($rooms as $room)
            @php
                $st = strtolower($room->status);
                $cardStyle = match($st) {
                    'vci', 'vacant_clean' => 'bg-white border-emerald-200 text-slate-900 hover:border-emerald-600 hover:shadow-md cursor-pointer',
                    'vdi' => 'bg-emerald-50 border-emerald-300 text-emerald-950',
                    'vcn' => 'bg-sky-50 border-sky-300 text-sky-950',
                    'vdn', 'vacant_dirty' => 'bg-amber-50 border-amber-300 text-amber-950',
                    'occ', 'occupied', 'occupied_clean' => 'bg-slate-100 border-slate-300 text-slate-900',
                    'ocd', 'occupied_dirty' => 'bg-purple-50 border-purple-300 text-purple-950',
                    'oo', 'out_of_order' => 'bg-rose-50 border-rose-300 text-rose-950',
                    default => 'bg-slate-50 border-slate-300 text-slate-700',
                };
                $statusLabel = match($st) {
                    'vci', 'vacant_clean' => 'VCI',
                    'vdi' => 'VDI',
                    'vcn' => 'VCN',
                    'vdn', 'vacant_dirty' => 'VDN',
                    'occ', 'occupied', 'occupied_clean' => 'OCC',
                    'ocd', 'occupied_dirty' => 'OCD',
                    'oo', 'out_of_order' => 'OO',
                    default => strtoupper(str_replace('_', ' ', $st)),
                };
                $badgeStyle = match($st) {
                    'vci', 'vacant_clean' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    'vdi' => 'bg-emerald-200 text-emerald-900 border-emerald-400',
                    'vcn' => 'bg-sky-100 text-sky-800 border-sky-300',
                    'vdn', 'vacant_dirty' => 'bg-amber-100 text-amber-800 border-amber-300',
                    'occ', 'occupied', 'occupied_clean' => 'bg-slate-800 text-white border-slate-800',
                    'ocd', 'occupied_dirty' => 'bg-purple-100 text-purple-800 border-purple-300',
                    'oo', 'out_of_order' => 'bg-rose-100 text-rose-800 border-rose-300',
                    default => 'bg-slate-100 text-slate-700 border-slate-300',
                };
                $isAvailable = in_array($st, ['vci', 'vacant_clean']);
                // Pembagian King / Twin deterministik (stabil per nomor kamar)
                $bedType = (crc32((string) $room->room_number) % 2 === 0) ? 'King' : 'Twin';
                $guestName = (in_array($st, ['occ', 'occupied', 'occupied_clean', 'ocd', 'occupied_dirty']) && $room->activeReservation)
                    ? $room->activeReservation->guest->full_name
                    : '';
                $searchText = strtolower($room->room_number . ' ' . $room->roomType->name . ' ' . $bedType . ' ' . $guestName . ' ' . $statusLabel);
            @endphp

            <div id="room-card-{{ $room->id }}"
                 data-floor="{{ $room->floor }}"
                 data-bed="{{ strtolower($bedType) }}"
                 data-search="{{ $searchText }}"
                 @if($isAvailable) onclick="openRackModal({{ $room->id }}, '{{ $room->room_number }}', 0)" @endif
                 class="rack-card aspect-square p-3.5 rounded-2xl border-2 {{ $cardStyle }} flex flex-col justify-between transition-all duration-200 shadow-xs">

                {{-- Top: Room Number & Status Badge --}}
                <div class="flex items-start justify-between gap-1.5">
                    <div class="min-w-0">
                        <div class="text-xl font-black tracking-tight leading-none">{{ $room->room_number }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider opacity-60 mt-1">Floor {{ $room->floor }}</div>
                    </div>
                    <span id="room-badge-{{ $room->id }}" class="px-2 py-0.5 rounded-lg text-[10px] font-extrabold border {{ $badgeStyle }} uppercase tracking-wide shrink-0">
                        {{ $statusLabel }}
                    </span>
                </div>

                {{-- Middle: Room Type & Bed Pill --}}
                <div class="space-y-1.5 my-auto py-1">
                    <div class="text-xs font-bold leading-snug truncate" title="{{ $room->roomType->name }}">{{ $room->roomType->name }}</div>
                    <div class="flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold {{ $bedType === 'King' ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : 'bg-teal-100 text-teal-800 border border-teal-200' }}">
                            {{ $bedType }} Bed
                        </span>
                    </div>
                </div>

                {{-- Bottom: Guest / Action Button --}}
                @if($guestName !== '')
                    <div class="p-2 rounded-xl bg-white/90 border border-slate-200 text-[11px] leading-tight">
                        <div class="font-bold text-slate-900 truncate">{{ $guestName }}</div>
                        <div class="text-[10px] text-slate-500 mt-0.5">Out: {{ \Carbon\Carbon::parse($room->activeReservation->check_out_date)->format('d M Y') }}</div>
                    </div>
                @elseif($isAvailable)
                    <span class="inline-flex w-full items-center justify-center py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-[11px] font-extrabold shadow-xs transition">
                        + Reserve
                    </span>
                @else
                    <span class="inline-flex w-full items-center justify-center py-2 rounded-xl bg-black/5 text-[10px] font-bold opacity-75 text-center leading-tight">
                        Managed by HK
                    </span>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Empty State --}}
    <div id="rack-empty" class="hidden bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs font-semibold text-slate-500">
        No rooms match your filter. Try clearing the search or selecting another floor/bed.
    </div>

    {{-- Pagination Bar --}}
    <div id="rack-pagination" class="flex flex-wrap items-center justify-center gap-1.5 pt-2"></div>

    <script>
        let currentRackPage = 1;

        function filterRoomRack(page = 1) {
            currentRackPage = page;
            const q = (document.getElementById('rack-search')?.value || '').trim().toLowerCase();
            const floor = document.getElementById('rack-floor')?.value || '';
            const bed = document.getElementById('rack-bed')?.value || '';
            const perPage = 15;

            const cards = Array.from(document.querySelectorAll('#rack-grid .rack-card'));
            const matched = cards.filter(card => {
                const matchFloor = !floor || card.dataset.floor === floor;
                const matchBed = !bed || card.dataset.bed === bed;
                const matchSearch = !q || (card.dataset.search || '').includes(q);
                return matchFloor && matchBed && matchSearch;
            });

            const total = matched.length;
            const totalPages = Math.max(1, Math.ceil(total / perPage));
            if (currentRackPage > totalPages) currentRackPage = totalPages;

            const start = (currentRackPage - 1) * perPage;
            const end = start + perPage;

            cards.forEach(c => c.classList.add('hidden'));
            matched.slice(start, end).forEach(c => c.classList.remove('hidden'));

            const emptyEl = document.getElementById('rack-empty');
            if (emptyEl) emptyEl.classList.toggle('hidden', total > 0);

            const infoEl = document.getElementById('rack-count-info');
            if (infoEl) infoEl.textContent = total > 0 ? `Showing ${start + 1}-${Math.min(end, total)} of ${total} rooms` : '0 rooms';

            renderRackPagination(totalPages);
        }

        function renderRackPagination(totalPages) {
            const pagEl = document.getElementById('rack-pagination');
            if (!pagEl) return;
            if (totalPages <= 1) {
                pagEl.innerHTML = '';
                return;
            }

            let html = '';
            const prevDisabled = currentRackPage === 1;
            html += `<button type="button" ${prevDisabled ? 'disabled' : `onclick="filterRoomRack(${currentRackPage - 1})"`} class="px-3 py-1.5 rounded-xl text-xs font-bold border ${prevDisabled ? 'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed' : 'bg-white text-slate-700 border-slate-300 hover:border-emerald-600'}">Prev</button>`;

            for (let i = 1; i <= totalPages; i++) {
                const active = i === currentRackPage;
                html += `<button type="button" onclick="filterRoomRack(${i})" class="w-8 h-8 rounded-xl text-xs font-extrabold border transition ${active ? 'bg-emerald-800 text-white border-emerald-800 shadow-xs' : 'bg-white text-slate-700 border-slate-300 hover:border-emerald-600'}">${i}</button>`;
            }

            const nextDisabled = currentRackPage === totalPages;
            html += `<button type="button" ${nextDisabled ? 'disabled' : `onclick="filterRoomRack(${currentRackPage + 1})"`} class="px-3 py-1.5 rounded-xl text-xs font-bold border ${nextDisabled ? 'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed' : 'bg-white text-slate-700 border-slate-300 hover:border-emerald-600'}">Next</button>`;

            pagEl.innerHTML = html;
        }

        document.addEventListener('DOMContentLoaded', () => filterRoomRack(1));
    </script>
</section>

            {{-- ==================== 4. RESERVASI & WALK-IN (FRIENDLY UI + AUTOFILL TAMU) ==================== --}}
            <section id="tab-reservation" class="tab-panel hidden">
                <div class="bg-white p-5 md:p-6 rounded-2xl border border-slate-200 shadow-xs space-y-5"><div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4"><div><h2 class="text-base font-extrabold text-slate-900">Form Guest Reservation &amp; Check-In</h2>
                            <p class="text-xs text-slate-500">Select a returning guest to auto-fill, or complete new guest details below</p>
                        </div>
                        @if($guests->count() > 0)
                            <div class="w-full sm:w-72"><select onchange="autofillGuest(this)" class="w-full rounded-xl border border-emerald-300 bg-emerald-50/70 px-3 py-2 text-xs font-bold text-emerald-950">
                                    <option value="">Auto-fill from Returning Guest ({{ $guests->count() }})...</option>
                                    @foreach($guests as $g)
                                        <option value='@json($g)'>{{ $g->full_name }} {{ $g->phone ? '(' . $g->phone . ')' : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('fo.reservations.store', [], false) }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">{{-- Kolom Kiri: Data Tamu --}}
                            <div class="space-y-3.5"><div class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">1. Guest Identity</div>

                                <div><label class="block text-xs font-bold text-slate-700 mb-1">Full Guest Name *</label>
                                    <input type="text" id="g-full-name" name="full_name" required placeholder="Guest full name" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-700 mb-1">ID Card / Passport No.</label>
                                        <input type="text" id="g-id-number" name="id_number" placeholder="ID / Passport number" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                    </div>
                                    <div><label class="block text-xs font-bold text-slate-700 mb-1">Phone / WhatsApp No.</label>
                                        <input type="text" id="g-phone" name="phone" placeholder="Phone / WhatsApp number" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-700 mb-1">Guest Email</label>
                                        <input type="email" id="g-email" name="email" placeholder="Guest email address" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                    </div>
                        <div>
    <label class="block text-xs font-bold text-slate-700 mb-1">Country</label>
    <select name="country" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-emerald-600 focus:outline-none">
        <option value="IND" selected>IND — Indonesia</option>
        <option value="MYS">MYS — Malaysia</option>
        <option value="SGP">SGP — Singapore</option>
        <option value="THA">THA — Thailand</option>
        <option value="PHL">PHL — Philippines</option>
        <option value="VNM">VNM — Vietnam</option>
        <option value="BRN">BRN — Brunei</option>
        <option value="JPN">JPN — Japan</option>
        <option value="KOR">KOR — South Korea</option>
        <option value="CHN">CHN — China</option>
        <option value="AUS">AUS — Australia</option>
        <option value="USA">USA — United States</option>
        <option value="GBR">GBR — United Kingdom</option>
        <option value="FRA">FRA — France</option>
        <option value="DEU">DEU — Germany</option>
        <option value="NLD">NLD — Netherlands</option>
        <option value="SAU">SAU — Saudi Arabia</option>
        <option value="ARE">ARE — United Arab Emirates</option>
        <option value="OTH">OTH — Other Country</option>
    </select>
</div>
                                    <div><label class="block text-xs font-bold text-slate-700 mb-1">Special Requests</label>
                                        <input type="text" id="g-preferences" name="preferences" placeholder="Guest special requests" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs">
                                    </div>
                                </div>

                                <div>
    <label class="block text-xs font-bold text-slate-700 mb-1.5">Source</label>
    <input type="hidden" name="booking_source" id="res-source-input" value="walk_in">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
        <button type="button" onclick="selectResSource(this, 'walk_in')" class="src-card py-2 px-2 rounded-xl text-[11px] font-bold border border-2 border-emerald-600 bg-emerald-50 text-emerald-900">Walk-In</button>
        <button type="button" onclick="selectResSource(this, 'individual')" class="src-card py-2 px-2 rounded-xl text-[11px] font-bold border border-slate-200 bg-white text-slate-600">Direct Booking</button>
        <button type="button" onclick="selectResSource(this, 'phone')" class="src-card py-2 px-2 rounded-xl text-[11px] font-bold border border-slate-200 bg-white text-slate-600">Phone</button>
        <button type="button" onclick="selectResSource(this, 'ota')" class="src-card py-2 px-2 rounded-xl text-[11px] font-bold border border-slate-200 bg-white text-slate-600">OTA</button>
    </div>

    <div id="ota-dropdown-wrap" class="mt-2.5 hidden">
        <select name="ota_or_group_name" id="ota-or-group-select" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-emerald-600 focus:outline-none">
            <option value="">— Select OTA —</option>
            <option value="Traveloka">Traveloka</option>
            <option value="Agoda">Agoda</option>
            <option value="Tiket.com">Tiket.com</option>
            <option value="Booking.com">Booking.com</option>
            <option value="Expedia">Expedia</option>
        </select>
    </div>
    <input type="hidden" id="phone-source-flag" value="">
</div>

<script>
function selectResSource(btn, key) {
    document.querySelectorAll('.src-card').forEach(b => {
        b.classList.remove('border-2', 'border-emerald-600', 'bg-emerald-50', 'text-emerald-900');
        b.classList.add('border-slate-200', 'bg-white', 'text-slate-600');
    });
    btn.classList.remove('border-slate-200', 'bg-white', 'text-slate-600');
    btn.classList.add('border-2', 'border-emerald-600', 'bg-emerald-50', 'text-emerald-900');

    const input = document.getElementById('res-source-input');
    const otaWrap = document.getElementById('ota-dropdown-wrap');
    const otaSelect = document.getElementById('ota-or-group-select');

    if (key === 'ota') {
        input.value = 'ota';
        otaWrap.classList.remove('hidden');
        if (otaSelect.value === 'Phone') otaSelect.value = '';
    } else if (key === 'phone') {
        input.value = 'individual';
        otaWrap.classList.add('hidden');
        // Pastikan nilai "Phone" ikut terkirim lewat ota_or_group_name
        let phoneOpt = Array.from(otaSelect.options).find(o => o.value === 'Phone');
        if (!phoneOpt) {
            phoneOpt = new Option('Phone', 'Phone');
            otaSelect.add(phoneOpt);
        }
        otaSelect.value = 'Phone';
    } else {
        input.value = key;
        otaWrap.classList.add('hidden');
        otaSelect.value = '';
    }
}
</script>
                            </div>

                            {{-- Kolom Kanan: Pilih Rooms, Tanggal & Paket Tarif --}}
                            <div class="space-y-3.5"><div class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">2. Rooms, Jadwal & Paket Tarif</div>

                                <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-700 mb-1">Check-In Date *</label>
                                        <input type="date" id="res-checkin-date" name="check_in_date" value="{{ today()->toDateString() }}" onchange="updateRatePreview()" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                                    </div>
                                    <div><label class="block text-xs font-bold text-slate-700 mb-1">Check-Out Date *</label>
                                        <input type="date" id="res-checkout-date" name="check_out_date" value="{{ today()->addDay()->toDateString() }}" onchange="updateRatePreview()" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                                    </div>
                                </div>

                                <div><label class="block text-xs font-bold text-slate-700 mb-1.5">Select Ready to Sell Room (Vacant Clean) *</label>
                                    @php $firstClean = $vacantCleanRooms->first(); @endphp
                                    <input type="hidden" name="room_id" id="res-room-input" value="{{ $firstClean?->id }}" data-rate="{{ $firstClean?->roomType?->base_rate ?? 0 }}">
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-40 overflow-y-auto p-1">@forelse($vacantCleanRooms as $vRoom)
                                            <button type="button" onclick="pickRoomCard(this, '{{ $vRoom->id }}', '{{ $vRoom->roomType->base_rate }}')" class="room-pick-card p-2.5 rounded-xl text-left border transition {{ $loop->first ? 'border-2 border-emerald-600 bg-emerald-50 text-emerald-950' : 'border-slate-200 bg-white text-slate-700 hover:border-emerald-400' }}">
                                                <div class="text-xs font-extrabold">Room {{ $vRoom->room_number }}</div>
                                                <div class="text-[10px] opacity-80">{{ $vRoom->roomType->name }}</div>
                                                
                                            </button>
                                        @empty
                                            <div class="col-span-3 p-3 rounded-xl bg-rose-50 text-rose-700 text-xs font-bold">All rooms are currently occupied or dirty. Set a room to Vacant Clean in the Room Rack.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <div><label class="block text-xs font-bold text-slate-700 mb-1.5">Rate Plan</label>
                                    <input type="hidden" name="rate_plan" id="res-plan-input" value="RO" data-supp="0">
                                    {{-- INPUT MANUAL GUEST SEGMENT & HARGA KAMAR (RTS INDIKATOR) --}}
<div id="pms-manual-rate-box" class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 mt-3">
    <div>
        <label class="block text-xs font-extrabold text-slate-700 mb-1">Guest Segment</label>
        <select name="guest_segment" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600">
            <option value="">— Select Segment —</option>
            <option value="FIT">FIT</option>
            <option value="GIT">GIT</option>
            <option value="Government">Government</option>
            <option value="Corporate">Corporate</option>
            <option value="VIP">VIP</option>
            <option value="VVIP">VVIP</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-extrabold text-slate-700 mb-1">Room Rate / Night (Manual)</label>
        <input type="number" id="custom-room-rate" name="custom_room_rate" min="0" step="1000"
            placeholder="Enter room rate (Rp)" oninput="if(typeof updateRatePreview==='function') updateRatePreview();"
            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
        <div id="rts-indicator-text" class="text-[10px] text-slate-500 mt-1">Room rate is entered manually as agreed.</div>
    </div>
</div>
<div class="grid grid-cols-2 gap-2.5 mt-3">@foreach(\App\Models\Reservation::RATE_PLANS as $code => $plan)
                                            <button type="button" onclick="pickPlanCard(this, '{{ $code }}', '{{ $plan['supplement'] }}')" class="plan-pick-card p-2 rounded-xl text-left border transition {{ $code === 'RO' ? 'border-2 border-emerald-600 bg-emerald-50 text-emerald-950' : 'border-slate-200 bg-white text-slate-700' }}"><div class="text-xs font-extrabold">{{ $code }}</div>
                                                <div class="text-[10px] leading-tight opacity-80">{{ $plan['name'] }}</div>
                                                <div class="text-[10px] font-bold text-amber-700 mt-0.5">+Rp {{ number_format($plan['supplement'], 0, ',', '.') }}</div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Ringkasan Kalkulasi Biaya Otomatis --}}
                                <div id="rate-preview-box" class="p-3.5 rounded-2xl bg-slate-900 text-white space-y-1"><div id="rate-preview-text" class="flex items-center justify-between text-xs text-emerald-300 font-semibold"><span>Estimasi Tarif Rooms:</span>
                                        <span>Rp 0 / malam</span>
                                    </div>
                                    <div id="rate-total-text" class="flex items-center justify-between text-sm font-extrabold text-amber-300 pt-1 border-t border-slate-700"><span>Total Bill (1 Night):</span>
                                        <span>Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-center">
                            <button type="submit" name="action_type" value="reserve" class="px-8 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs shadow-sm transition cursor-pointer">
                                Save as Reservation (Booking)
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            {{-- ==================== 5. IN-HOUSE & GUEST FOLIO (DENGAN KALKULATOR KEMBALIAN) ==================== --}}
            <section id="tab-inhouse" class="tab-panel hidden space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="text-base font-extrabold text-slate-900">In-House Guest Folio, Settlement &amp; Check-Out</h2>
                    <p class="text-xs text-slate-500">Record extra charges, auto-calculate settlement change, and process guest Check-Out</p></div><button type="button" onclick="const co=document.querySelector('#tab-inhouse form[action*=checkout] button'); if(co){co.scrollIntoView({behavior:'smooth',block:'center'});}else{alert('No guests are ready for Check-Out yet (ensure all balances are paid).');}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold transition shadow-xs shrink-0">Check-Out</button>
                </div>

                @forelse($reservations as $res)
                    @php $sisaTagihan = max(0, (float) $res->balance); @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden"><div class="p-4 bg-slate-900 text-white flex flex-wrap items-center justify-between gap-3"><div><div class="flex items-center gap-2"><span class="px-2.5 py-0.5 rounded-lg bg-emerald-600 text-xs font-extrabold">Room {{ $res->room->room_number }}</span>
                                    <span class="font-extrabold text-sm">{{ $res->guest->full_name }}</span>
                                    <span class="text-[11px] text-amber-300 font-bold">({{ $res->booking_code }})</span>
                                </div>
                                <div class="text-[11px] text-slate-300 mt-1">{{ $res->room->roomType->name }} &bull; Plan {{ $res->rate_plan }} &bull;
                                    {{ \Carbon\Carbon::parse($res->check_in_date)->format('d M') }} - {{ \Carbon\Carbon::parse($res->check_out_date)->format('d M Y') }}
                                </div>
                            </div>

                            <div class="flex items-center gap-3"><div class="text-right"><div class="text-[10px] uppercase text-slate-400">Sisa Saldo Folio</div>
                                    <div class="text-base font-extrabold {{ $sisaTagihan > 0 ? 'text-amber-400' : 'text-emerald-400' }}">
                                        {{ $sisaTagihan > 0 ? 'Rp ' . number_format($sisaTagihan, 0, ',', '.') : 'LUNAS (Rp 0)' }}
                                    </div>
                                </div>

                                @if($res->status === 'reserved')
                                    <form action="{{ route('fo.reservations.checkin', $res, false) }}" method="POST">
                                        @csrf
                                        <button class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold">Check-In</button>
                                    </form>
                                @elseif($sisaTagihan > 0)
                                    <a href="{{ route('fo.payments.index', ['reservation_id' => $res->id]) }}" class="px-3 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-extrabold">
                                        Lunasi (Rp {{ number_format($sisaTagihan, 0, ',', '.') }})
                                    </a>
                                    <button type="button" disabled title="Check-out is locked until the full balance is paid" class="px-3 py-2 rounded-xl bg-slate-800 text-slate-400 border border-slate-700 text-xs font-extrabold cursor-not-allowed">Check-Out
                                    </button>
                                @else
                                    <form action="{{ route('fo.reservations.checkout', $res, false) }}" method="POST">
                                        @csrf
                                        <button class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">Check-Out
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div class="p-4 grid grid-cols-1 lg:grid-cols-3 gap-4 bg-stone-50/60">{{-- Rincian Folio --}}
                            <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2"><div class="text-xs font-extrabold text-slate-700 uppercase">Rincian Transaksi Folio</div>
                                <div class="divide-y divide-slate-100 max-h-52 overflow-y-auto text-xs">@foreach($res->folioItems as $item)
                                        <div class="py-2 flex items-start justify-between gap-2"><div><div class="font-semibold text-slate-800">{{ $item->description }}</div>
                                                <div class="text-[10px] text-slate-400">{{ $item->created_at->format('d/m H:i') }} {{ $item->payment_method ? '• ' . strtoupper($item->payment_method) : '' }}</div>
                                            </div>
                                            <div class="font-extrabold shrink-0 {{ $item->type === 'payment' ? 'text-emerald-700' : 'text-rose-600' }}">
                                                {{ $item->type === 'payment' ? '-' : '+' }} Rp {{ number_format($item->amount, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Form Charge / Pembayaran + Kalkulator Kembalian --}}
                            <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2.5"><div class="text-xs font-extrabold text-slate-700 uppercase">Add Charge / Payment</div>
                                <form action="{{ route('fo.reservations.folio.add', $res, false) }}" method="POST" class="space-y-2 folio-calc-form" data-balance="{{ $sisaTagihan }}">
                                    @csrf
                                    <div class="grid grid-cols-2 gap-1.5"><input type="hidden" name="type" value="payment" class="folio-type-val">
                                        <button type="button" onclick="pickFolioType(this, 'payment')" class="ft-btn py-2 px-2.5 rounded-xl text-xs font-extrabold border-2 border-emerald-600 bg-emerald-50 text-emerald-900 transition">✓ Payment</button>
                                        <button type="button" onclick="pickFolioType(this, 'charge')" class="ft-btn py-2 px-2.5 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-600 transition">+ Tambah Charge</button>
                                    </div>

                                    <div class="pm-box grid grid-cols-4 gap-1.5"><input type="hidden" name="payment_method" value="cash" class="folio-pm-val">
                                        <button type="button" onclick="pickFolioPm(this, 'cash')" class="fpm-btn py-2 px-1 rounded-xl text-xs font-extrabold border-2 border-emerald-600 bg-emerald-600 text-white shadow-xs transition">💵 Cash</button>
                                        <button type="button" onclick="pickFolioPm(this, 'qris')" class="fpm-btn py-2 px-1 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700 hover:border-emerald-500 transition">📱 QRIS</button>
                                        <button type="button" onclick="pickFolioPm(this, 'transfer')" class="fpm-btn py-2 px-1 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700 hover:border-emerald-500 transition">🏦 Transfer</button>
                                        <button type="button" onclick="pickFolioPm(this, 'debit')" class="fpm-btn py-2 px-1 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700 hover:border-emerald-500 transition">Debit</button>
                                    </div>

                                    <div class="ci-inline-box hidden"><select onchange="applyInlineChargeIndicator(this)" class="w-full border border-amber-300 bg-amber-50 rounded-xl px-2.5 py-1.5 text-xs font-bold text-amber-950 mb-1.5">
                                            <option value="">-- Ketik manual nama & nominal charge --</option>
                                            @foreach($chargeIndicators as $ci)
                                                <option value="{{ $ci->default_amount }}" data-name="{{ $ci->name }} ({{ $ci->category }})">
                                                    [{{ $ci->category }}] {{ $ci->name }} — Rp {{ number_format($ci->default_amount, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input type="text" name="description" value="Room Bill Settlement" required placeholder="Transaction description" class="folio-desc-input w-full border border-slate-300 rounded-xl px-3 py-2 text-xs">

                                    <div class="flex gap-1.5"><div class="relative flex-1"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-extrabold text-slate-400">Rp</span>
                                            <input type="hidden" name="amount" class="folio-amount-raw">
                                            <input type="text" inputmode="numeric" placeholder="Nominal uang diterima" oninput="formatAndCalcFolio(this)" required class="folio-amount-input w-full border border-slate-300 rounded-xl pl-8 pr-3 py-2 text-sm font-extrabold text-slate-900">
                                        </div>
                                        @if($sisaTagihan > 0)
                                            <button type="button" onclick="fillExactBalance(this, {{ $sisaTagihan }})" class="px-3 py-2 rounded-xl bg-amber-100 text-amber-950 text-xs font-extrabold hover:bg-amber-200 shrink-0">Bayar Pas
                                            </button>
                                        @endif
                                    </div>

                                    {{-- Kalkulator Kembalian Real-time (Otomatis muncul jelas saat nominal > tagihan) --}}
                                    <div class="folio-change-preview p-2.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold flex items-center justify-between text-slate-700"><span>Total Bill:</span>
                                        <span>Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</span>
                                    </div>

                                    <button type="submit" class="w-full py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-extrabold transition">Save Folio Transaction
                                    </button>
                                </form>
                            </div>

                            {{-- Room Move & Extend Stay --}}
                            <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-3"><div class="text-xs font-extrabold text-slate-700 uppercase">Room Move & Extend Stay</div>
                                <form action="{{ route('fo.reservations.room-move', $res, false) }}" method="POST" class="space-y-1.5">
                                    @csrf
                                    <label class="block text-[11px] font-semibold text-slate-500">Pindah ke Room Kosong:</label>
                                    <div class="flex gap-1.5"><select name="new_room_id" class="flex-1 border border-slate-300 rounded-lg px-2 py-1.5 text-xs font-semibold">
                                            @foreach($vacantCleanRooms as $vRoom)
                                                <option value="{{ $vRoom->id }}">Room {{ $vRoom->room_number }} ({{ $vRoom->roomType->name }})</option>
                                            @endforeach
                                        </select>
                                        <button class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-lg text-xs font-bold">Move</button>
                                    </div>
                                </form>

                                <form action="{{ route('fo.reservations.extend-stay', $res, false) }}" method="POST" class="space-y-1.5 pt-2 border-t border-slate-100">
                                    @csrf
                                    <label class="block text-[11px] font-semibold text-slate-500">Perpanjang Check-Out (Extend Stay):</label>
                                    <div class="flex gap-1.5"><input type="date" name="new_check_out_date" min="{{ \Carbon\Carbon::parse($res->check_out_date)->addDay()->toDateString() }}" value="{{ \Carbon\Carbon::parse($res->check_out_date)->addDay()->toDateString() }}" class="flex-1 border border-slate-300 rounded-lg px-2 py-1.5 text-xs font-semibold">
                                        <button class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-3 py-1.5 rounded-lg text-xs font-extrabold">Extend</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center text-xs text-slate-400">No active In-House guests or Reservations.
                    </div>
                @endforelse
            </section>

            {{-- ==================== 6. CASH REPORT & CRM ==================== --}}
            <section id="tab-reports" class="tab-panel hidden space-y-6">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4"><div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="text-base font-extrabold text-slate-900">Laporan Keuangan & Rekap Pelunasan</h2>
                            <p class="text-xs text-slate-500">Terhubung otomatis dengan setiap pelunasan & pembayaran di Guest Folio</p>
                        </div>
                        <form method="GET" action="{{ route('fo.index', [], false) }}" class="flex items-center gap-2 text-xs">
                            <input type="date" name="start_date" value="{{ $startDate }}" class="border border-slate-300 rounded-xl px-2.5 py-1.5">
                            <span>s/d</span>
                            <input type="date" name="end_date" value="{{ $endDate }}" class="border border-slate-300 rounded-xl px-2.5 py-1.5">
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white font-bold">Filter</button>
                        </form>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3"><div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200"><div class="text-[10px] font-bold uppercase text-emerald-700">Total Masuk</div>
                            <div class="text-base font-extrabold text-emerald-950 mt-0.5">Rp {{ number_format($cashSummary['total'], 0, ',', '.') }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><div class="text-[10px] font-bold uppercase text-slate-500">Cash</div>
                            <div class="text-sm font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($cashSummary['cash'], 0, ',', '.') }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><div class="text-[10px] font-bold uppercase text-slate-500">QRIS</div>
                            <div class="text-sm font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($cashSummary['qris'], 0, ',', '.') }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><div class="text-[10px] font-bold uppercase text-slate-500">Transfer</div>
                            <div class="text-sm font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($cashSummary['transfer'], 0, ',', '.') }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><div class="text-[10px] font-bold uppercase text-slate-500">Debit</div>
                            <div class="text-sm font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($cashSummary['debit'], 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                                <tr>
                                    <th class="p-2.5">Date & Time</th>
                                    <th class="p-2.5">Tamu & Rooms</th>
                                    <th class="p-2.5">Rincian Pelunasan</th>
                                    <th class="p-2.5">Method</th>
                                    <th class="p-2.5 text-right">Jumlah Diterima</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($filteredPayments as $pay)
                                    <tr>
                                        <td class="p-2.5 text-slate-500">{{ $pay->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="p-2.5 font-bold">{{ $pay->reservation?->guest?->full_name ?? '-' }} (Room {{ $pay->reservation?->room?->room_number ?? '-' }})</td>
                                        <td class="p-2.5 text-slate-600">{{ $pay->description }}</td>
                                        <td class="p-2.5 uppercase font-bold">{{ $pay->payment_method }}</td>
                                        <td class="p-2.5 text-right font-extrabold text-emerald-700">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="p-5 text-center text-slate-400">No data available pelunasan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- ==================== 7. MASTER KAMAR & MANAJEMEN USER (FULL CRUD DINAMIS) ==================== --}}
            <section id="tab-master-data" class="tab-panel hidden space-y-6">

                {{-- A. CRUD TIPE KAMAR (ROOM TYPES) — KLIK PRESET / DATABASE ATAU CUSTOM --}}
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4"><div class="flex flex-wrap items-center justify-between gap-2"><div><h2 class="text-base font-extrabold text-slate-900">Master Tipe Room & Harga Dasar</h2>
                            <p class="text-xs text-slate-500">Klik preset / salin dari database untuk isi cepat, atau ketik tipe kamar custom</p>
                        </div>
                    </div>

                    {{-- Quick Click Chips: Salin dari Database & Preset Standar --}}
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2"><div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Klik Cepat Isi Otomatis (Dari Database & Preset):</div>
                        <div class="flex flex-wrap gap-1.5">@foreach($roomTypes as $rtPreset)
                                <button type="button"
                                    onclick="fillRoomTypeForm('{{ addslashes($rtPreset->name) }} (Baru)', {{ (int) $rtPreset->base_rate }}, '{{ addslashes($rtPreset->description ?? '') }}')"
                                    class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-[11px] font-bold text-emerald-900 transition">
                                    Salin: {{ $rtPreset->name }} (Rp {{ number_format($rtPreset->base_rate, 0, ',', '.') }})
                                </button>
                            @endforeach
                            @foreach([
                                ['Superior Room', 450000, 'Queen/Twin bed, AC, Smart TV, Wi-Fi, Coffee Maker'],
                                ['Family Suite', 750000, '2 Double bed, Ruang keluarga, Kulkas, Balkon'],
                                ['Junior Suite', 850000, 'King bed, Sofa lounge, Bathtub, Breakfast 2 pax'],
                            ] as $preset)
                                <button type="button"
                                    onclick="fillRoomTypeForm('{{ $preset[0] }}', {{ $preset[1] }}, '{{ $preset[2] }}')"
                                    class="px-2.5 py-1 rounded-lg bg-white hover:bg-amber-50 border border-slate-300 text-[11px] font-bold text-slate-700 transition">+ {{ $preset[0] }} (Rp {{ number_format($preset[1], 0, ',', '.') }})
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <form action="{{ route('fo.room-types.store', [], false) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @csrf
                        <input type="text" id="rt-name-inp" name="name" required placeholder="Nama tipe kamar (custom / preset)" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold">
                        <input type="number" id="rt-rate-inp" name="base_rate" required min="0" placeholder="Tarif Dasar / Malam (Rp)" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold">
                        <input type="text" id="rt-desc-inp" name="description" placeholder="Fasilitas / Deskripsi singkat" class="border border-slate-300 rounded-xl px-3 py-2 text-xs">
                        <button type="submit" class="py-2 px-4 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs shadow-xs transition">+ Tambah Tipe Rooms</button>
                    </form>

                    <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                                <tr>
                                    <th class="p-2.5">Nama Tipe</th>
                                    <th class="p-2.5">Tarif Dasar (Rp)</th>
                                    <th class="p-2.5">Deskripsi</th>
                                    <th class="p-2.5">Jumlah Rooms</th>
                                    <th class="p-2.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($roomTypes as $rt)
                                    <tr>
                                        <form action="{{ route('fo.room-types.update', $rt, false) }}" method="POST">
                                            @csrf @method('PUT')
                                            <td class="p-2"><input type="text" name="name" value="{{ $rt->name }}" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-bold w-full"></td>
                                            <td class="p-2"><input type="number" name="base_rate" value="{{ (int) $rt->base_rate }}" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-bold w-32"></td>
                                            <td class="p-2"><input type="text" name="description" value="{{ $rt->description }}" class="border border-slate-200 rounded-lg px-2 py-1 text-xs w-full"></td>
                                            <td class="p-2 font-bold text-slate-600">{{ $rt->rooms_count }} Rooms</td>
                                            <td class="p-2 text-right whitespace-nowrap space-x-1">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 font-bold hover:bg-amber-200">Save</button>
                                        </form>
                                        <form action="{{ route('fo.room-types.destroy', $rt, false) }}" method="POST" class="inline" data-no-ajax="true">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold hover:bg-rose-200">Delete</button>
                                        </form>
                                            </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- B. CRUD KAMAR DINAMIS (ROOMS) — AUTO NOMOR DATABASE, KLIK LANTAI & TIPE, ATAU CUSTOM --}}
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4"><div class="flex flex-wrap items-center justify-between gap-2"><div><h2 class="text-base font-extrabold text-slate-900">Master Daftar Room Dinamis</h2>
                            <p class="text-xs text-slate-500">Pilih lantai & tipe kamar dari database (nomor otomatis terisi), atau ketik nomor kamar custom</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-900 text-[11px] font-extrabold">Total Terdaftar: {{ $rooms->count() }} Rooms
                        </span>
                    </div>

                    {{-- Panel Klik-Klik Cepat Lantai & Tipe Room dari Database --}}
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3"><div class="flex flex-wrap items-center justify-between gap-2"><div class="flex flex-wrap items-center gap-1.5"><span class="text-[10px] font-extrabold uppercase text-slate-500 mr-1">1. Pilih Lantai (Auto-Nomor):</span>
                                @foreach([1, 2, 3, 4, 5] as $fl)
                                    <button type="button" onclick="selectFloorAutoRoom({{ $fl }})"
                                        class="px-2.5 py-1 rounded-lg bg-white hover:bg-emerald-700 hover:text-white border border-slate-300 text-xs font-extrabold text-slate-800 transition">Lt. {{ $fl }}
                                    </button>
                                @endforeach
                            </div>
                            <button type="button" onclick="quickGenerateNextRoom()"
                                class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-extrabold shadow-xs transition">1-Klik Tambah Room Berikutnya
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5"><span class="text-[10px] font-extrabold uppercase text-slate-500 mr-1">2. Pilih Tipe Room (Database):</span>
                            @foreach($roomTypes as $rtChip)
                                <button type="button" onclick="selectRoomTypeChip({{ $rtChip->id }})"
                                    class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-200 border border-emerald-200 text-[11px] font-bold text-emerald-950 transition">
                                    {{ $rtChip->name }} (Rp {{ number_format($rtChip->base_rate, 0, ',', '.') }})
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <form id="quick-room-form" action="{{ route('fo.rooms.store', [], false) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
                        @csrf
                        <div><label class="block text-[10px] font-bold text-slate-500 mb-1">Nomor Room (Auto / Custom)</label>
                            <input type="text" id="rm-number-inp" name="room_number" required placeholder="Nomor kamar" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-extrabold text-slate-900">
                        </div>
                        <div><label class="block text-[10px] font-bold text-slate-500 mb-1">Lantai</label>
                            <input type="number" id="rm-floor-inp" name="floor" required min="1" value="1" oninput="updateAutoRoomNumber(this.value)" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold">
                        </div>
                        <div><label class="block text-[10px] font-bold text-slate-500 mb-1">Tipe Rooms</label>
                            <select id="rm-type-select" name="room_type_id" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                                @foreach($roomTypes as $rt)
                                    <option value="{{ $rt->id }}">{{ $rt->name }} (Rp {{ number_format($rt->base_rate, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div><label class="block text-[10px] font-bold text-slate-500 mb-1">Status Awal</label>
                            <select name="status" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                                <option value="vacant_clean">Vacant Clean</option>
                                <option value="vacant_dirty">Vacant Dirty</option>
                                <option value="out_of_order">Out of Order</option>
                            </select>
                        </div>
                        <div class="flex items-end"><button type="submit" class="w-full py-2 px-4 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs shadow-xs transition">+ Tambah Rooms</button>
                        </div>
                    </form>

                    <script>
                        window.EXISTING_ROOM_NUMBERS = @json($rooms->pluck('room_number')->values());

                        function fillRoomTypeForm(name, rate, desc) {
                            document.getElementById('rt-name-inp').value = name;
                            document.getElementById('rt-rate-inp').value = rate;
                            document.getElementById('rt-desc-inp').value = desc;
                            document.getElementById('rt-name-inp').focus();
                        }

                        function updateAutoRoomNumber(floor) {
                            const fl = parseInt(floor, 10) || 1;
                            const nums = (window.EXISTING_ROOM_NUMBERS || [])
                                .map(n => parseInt(String(n).replace(/\D/g, ''), 10))
                                .filter(n => !isNaN(n) && n >= fl * 100 && n < (fl + 1) * 100);
                            const nextNum = nums.length > 0 ? Math.max(...nums) + 1 : (fl * 100 + 1);
                            const inp = document.getElementById('rm-number-inp');
                            if (inp) inp.value = String(nextNum);
                        }

                        function selectFloorAutoRoom(fl) {
                            const flInp = document.getElementById('rm-floor-inp');
                            if (flInp) flInp.value = fl;
                            updateAutoRoomNumber(fl);
                        }

                        function selectRoomTypeChip(typeId) {
                            const sel = document.getElementById('rm-type-select');
                            if (sel) sel.value = String(typeId);
                        }

                        function quickGenerateNextRoom() {
                            const inp = document.getElementById('rm-number-inp');
                            if (!inp || !inp.value) updateAutoRoomNumber(document.getElementById('rm-floor-inp')?.value || 1);
                            document.getElementById('quick-room-form')?.requestSubmit();
                        }

                        document.addEventListener('DOMContentLoaded', () => updateAutoRoomNumber(1));
                    </script>

                    <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                                <tr>
                                    <th class="p-2.5">No. Rooms</th>
                                    <th class="p-2.5">Lantai</th>
                                    <th class="p-2.5">Tipe Rooms</th>
                                    <th class="p-2.5">Status</th>
                                    <th class="p-2.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($rooms as $rm)
                                    <tr>
                                        <form action="{{ route('fo.rooms.update', $rm, false) }}" method="POST">
                                            @csrf @method('PUT')
                                            <td class="p-2"><input type="text" name="room_number" value="{{ $rm->room_number }}" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-extrabold w-24"></td>
                                            <td class="p-2"><input type="number" name="floor" value="{{ $rm->floor }}" class="border border-slate-200 rounded-lg px-2 py-1 text-xs w-16"></td>
                                            <td class="p-2">
                                                <select name="room_type_id" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-semibold">
                                                    @foreach($roomTypes as $rt)
                                                        <option value="{{ $rt->id }}" {{ $rm->room_type_id === $rt->id ? 'selected' : '' }}>{{ $rt->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="p-2">
                                                <select name="status" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-semibold">
                                                    @foreach(['vacant_clean' => 'Vacant Clean', 'occupied' => 'Occupied', 'vacant_dirty' => 'Vacant Dirty', 'out_of_order' => 'Out of Order'] as $stK => $stL)
                                                        <option value="{{ $stK }}" {{ $rm->status === $stK ? 'selected' : '' }}>{{ $stL }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="p-2 text-right whitespace-nowrap space-x-1">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 font-bold hover:bg-amber-200">Save</button>
                                        </form>
                                        <form action="{{ route('fo.rooms.destroy', $rm, false) }}" method="POST" class="inline" data-no-ajax="true">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold hover:bg-rose-200">Delete</button>
                                        </form>
                                            </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- C. CRUD Master Indikator Charge dinonaktifkan (input manual oleh FO) --}}
{{-- D. MODE PRAKTIKUM MAHASISWA: BERSIHKAN / HAPUS DATA DUMMY LATIHAN --}}
                <div class="bg-gradient-to-br from-rose-50 via-white to-amber-50 p-5 rounded-2xl border-2 border-rose-200 shadow-xs space-y-4"><div class="flex flex-wrap items-start justify-between gap-3"><div class="space-y-1"><div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-extrabold uppercase tracking-wider">Lab Praktikum & Simulasi Mahasiswa
                            </div>
                            <h2 class="text-base font-extrabold text-slate-900">Reset / Hapus Seluruh Data Dummy Praktikum</h2>
                            <p class="text-xs text-slate-600 max-w-2xl">
                                Gunakan fitur ini setelah mahasiswa selesai melakukan simulasi / pelatihan Front Office agar seluruh data latihan
                                (<strong>Profil Tamu, Reservasi, Check-In, Transaksi Folio & Saldo Keuangan</strong>) dibersihkan kembali ke <strong>Rp 0</strong>
                                dan seluruh status kamar otomatis kembali menjadi <strong>Vacant Clean</strong>. Master Tipe Rooms, Nomor Rooms, dan Akun User tetap aman.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('fo.sandbox.reset', [], false) }}" method="POST"
                          data-confirm-title="Reset & Hapus Semua Data Dummy Praktikum?"
                          data-confirm-message="Seluruh data simulasi tamu, reservasi, transaksi folio, dan saldo Rp akan dihapus permanen serta status semua kamar dikembalikan ke Vacant Clean. Master Room & Akun User tetap aman."
                          data-confirm-btn="Ya, Bersihkan Data Praktikum"
                          class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-rose-200/70">
                        @csrf
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer select-none"><input type="checkbox" name="include_lecturer" value="1" class="w-4 h-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            <span>Ikut bersihkan riwayat presensi mengajar dosen dummy (opsional)</span>
                        </label>

                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition flex items-center gap-2"><span></span>
                            <span>Hapus Data Dummy & Reset Lab Praktikum</span>
                        </button>
                    </form>
                </div>
            </section>

        
            {{-- TAB: GUEST LIST --}}
            <div id="tab-guest-list" class="tab-panel hidden space-y-4">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-4 md:p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        <div>
                            <h2 class="text-base md:text-lg font-extrabold text-slate-900">Guest List</h2>
                            <p class="text-xs text-slate-500">Database tamu yang pernah melakukan reservasi / menginap</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="text" id="gl-search" oninput="glFilter()" placeholder="Cari nama, ID, HP, email..."
                                class="w-full sm:w-56 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-emerald-600 focus:outline-none">
                            <input type="date" id="gl-date" onchange="glFilter()" title="Filter tanggal"
                                class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-emerald-600 focus:outline-none">
                            <button type="button" onclick="glReset()"
                                class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-slate-600 transition">
                                Reset
                            </button>
                            <span id="gl-total-badge" class="inline-flex items-center px-3 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Total: {{ $guests->count() }} Tamu
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 uppercase text-[11px] font-bold border-b border-slate-200">
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Full Name</th>
                                    <th class="px-4 py-3">ID / Passport</th>
                                    <th class="px-4 py-3">Phone</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Special Requests</th>
                                    <th class="px-4 py-3 text-center">Date</th>
                                    <th class="px-4 py-3 text-center">Stays</th>
                                    <th class="px-4 py-3 text-center">Action &amp; Billing (A4)</th>
                                </tr>
                            </thead>
                            <tbody id="gl-tbody" class="divide-y divide-slate-100">
                                @forelse($guests as $i => $guest)
                                    @php
                                        $gDate = optional($guest->created_at)->format('Y-m-d') ?? '';
                                        $gDateLabel = optional($guest->created_at)->format('d M Y') ?? '-';
                                        $latestRes = $guest->reservations->first();
                                        $folioItems = $latestRes ? $latestRes->folioItems : collect();
                                        $subtotalCharges = (float) $folioItems->where('type', 'charge')->sum('amount');
                                        $serviceCharge = round($subtotalCharges * 0.10, 2);
                                        $taxPb1 = round(($subtotalCharges + $serviceCharge) * 0.11, 2);
                                        $grandTotal = $subtotalCharges + $serviceCharge + $taxPb1;
                                        $totalPayments = (float) $folioItems->where('type', 'payment')->sum('amount');
                                        $folioBalance = $grandTotal - $totalPayments;
                                        $isPaid = $grandTotal > 0 ? ($folioBalance <= 0) : ($totalPayments > 0 || $subtotalCharges == 0);
                                        $gPayload = json_encode([
                                            'full_name' => $guest->full_name,
                                            'id_number' => $guest->id_number ?? '',
                                            'phone' => $guest->phone ?? '',
                                            'email' => $guest->email ?? '',
                                            'preferences' => $guest->preferences ?? '',
                                            'date' => $gDateLabel,
                                            'room_number' => optional(optional($latestRes)->room)->room_number ?? '-',
                                            'check_in' => optional($latestRes)->check_in_date ? \Carbon\Carbon::parse($latestRes->check_in_date)->format('d M Y') : '-',
                                            'check_out' => optional($latestRes)->check_out_date ? \Carbon\Carbon::parse($latestRes->check_out_date)->format('d M Y') : '-',
                                            'items' => $folioItems->map(fn($it) => [
                                                'date' => optional($it->created_at)->format('d M Y') ?? '-',
                                                'description' => $it->description,
                                                'type' => $it->type,
                                                'method' => $it->payment_method ?? '',
                                                'amount' => (float) $it->amount,
                                            ])->values()->all(),
                                            'subtotal' => $subtotalCharges,
                                            'service' => $serviceCharge,
                                            'tax' => $taxPb1,
                                            'grand_total' => $grandTotal,
                                            'payments' => $totalPayments,
                                            'balance' => $folioBalance,
                                            'is_paid' => $isPaid,
                                        ]);
                                    @endphp
                                    <tr class="gl-row hover:bg-slate-50/80 transition"
                                        data-search="{{ strtolower(($guest->full_name ?? '') . ' ' . ($guest->id_number ?? '') . ' ' . ($guest->phone ?? '') . ' ' . ($guest->email ?? '')) }}"
                                        data-date="{{ $gDate }}">
                                        <td class="px-4 py-3 text-slate-500 font-semibold gl-num">{{ $i + 1 }}</td>
                                        <td class="px-4 py-3 font-bold text-slate-900">{{ $guest->full_name }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $guest->id_number ?: '-' }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $guest->phone ?: '-' }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $guest->email ?: '-' }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $guest->preferences ?: '-' }}</td>
                                        <td class="px-4 py-3 text-center text-slate-600 whitespace-nowrap">{{ $gDateLabel }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $guest->reservations_count }}x
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap items-center justify-center gap-1.5">
                                                <button type="button" onclick='glCheckIn(@json($gPayload))'
                                                    class="px-2.5 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-[11px] font-bold transition whitespace-nowrap">
                                                    Check-In
                                                </button>
                                                <span class="px-2 py-1 rounded-lg text-[10px] font-extrabold tracking-wide whitespace-nowrap {{ $isPaid ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                                    {{ $isPaid ? 'LUNAS' : 'BELUM LUNAS' }}
                                                </span>
                                                <button type="button" onclick='glPrintFolio(@json($gPayload))'
                                                    class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-[11px] font-bold transition whitespace-nowrap">
                                                    Guest Folio
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-4 py-8 text-center text-slate-400">
                                            Belum ada data tamu di database.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Bar --}}
                    <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-600">
                        <div id="gl-page-info" class="font-medium">Menampilkan data</div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" id="gl-prev" onclick="glChangePage(-1)"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 font-bold disabled:opacity-40 disabled:cursor-not-allowed">
                                Prev
                            </button>
                            <span id="gl-page-num" class="px-3 py-1.5 font-extrabold text-slate-800">1 / 1</span>
                            <button type="button" id="gl-next" onclick="glChangePage(1)"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 font-bold disabled:opacity-40 disabled:cursor-not-allowed">
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
            let glPage = 1;
            const glPerPage = 10;

            function glGetFilteredRows() {
                const q = (document.getElementById('gl-search')?.value || '').trim().toLowerCase();
                const d = (document.getElementById('gl-date')?.value || '').trim();
                return Array.from(document.querySelectorAll('#gl-tbody .gl-row')).filter(row => {
                    const matchQ = !q || (row.dataset.search || '').includes(q);
                    const matchD = !d || (row.dataset.date || '') === d;
                    return matchQ && matchD;
                });
            }

            function glRender() {
                const allRows = Array.from(document.querySelectorAll('#gl-tbody .gl-row'));
                const filtered = glGetFilteredRows();
                const totalPages = Math.max(1, Math.ceil(filtered.length / glPerPage));
                if (glPage > totalPages) glPage = totalPages;
                if (glPage < 1) glPage = 1;

                const start = (glPage - 1) * glPerPage;
                const end = start + glPerPage;

                allRows.forEach(r => r.classList.add('hidden'));
                filtered.slice(start, end).forEach((r, idx) => {
                    r.classList.remove('hidden');
                    const numCell = r.querySelector('.gl-num');
                    if (numCell) numCell.textContent = start + idx + 1;
                });

                const badge = document.getElementById('gl-total-badge');
                if (badge) badge.textContent = 'Total: ' + filtered.length + ' Tamu';

                const info = document.getElementById('gl-page-info');
                if (info) {
                    info.textContent = filtered.length === 0
                        ? 'Tidak ada data yang cocok'
                        : 'Menampilkan ' + (start + 1) + '–' + Math.min(end, filtered.length) + ' dari ' + filtered.length + ' tamu';
                }

                const pNum = document.getElementById('gl-page-num');
                if (pNum) pNum.textContent = glPage + ' / ' + totalPages;

                const prev = document.getElementById('gl-prev');
                const next = document.getElementById('gl-next');
                if (prev) prev.disabled = glPage <= 1;
                if (next) next.disabled = glPage >= totalPages;
            }

            function glFilter() {
                glPage = 1;
                glRender();
            }

            function glReset() {
                const s = document.getElementById('gl-search');
                const d = document.getElementById('gl-date');
                if (s) s.value = '';
                if (d) d.value = '';
                glPage = 1;
                glRender();
            }

            function glChangePage(delta) {
                glPage += delta;
                glRender();
            }

            function glCheckIn(raw) {
                const g = typeof raw === 'string' ? JSON.parse(raw) : raw;
                if (typeof switchTab === 'function') switchTab('reservation');
                const setVal = (sel, val) => {
                    const el = document.querySelector(sel);
                    if (el) el.value = val || '';
                };
                setVal('input[name="full_name"]', g.full_name);
                setVal('input[name="id_number"]', g.id_number);
                setVal('input[name="phone"]', g.phone);
                setVal('input[name="email"]', g.email);
                setVal('#g-preferences, input[name="preferences"]', g.preferences);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function glPrintFolio(raw) {
                const g = typeof raw === 'string' ? JSON.parse(raw) : raw;
                const fmt = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
                const today = new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                const refCode = 'FOLIO-' + Date.now().toString().slice(-6);
                const statusText = g.is_paid ? 'LUNAS' : 'BELUM LUNAS';
                const statusColor = g.is_paid ? '#065f46' : '#be123c';
                const statusBg = g.is_paid ? '#ecfdf5' : '#fff1f2';
                const rows = (g.items && g.items.length)
                    ? g.items.map(it => `<tr>
                        <td>${it.date}</td>
                        <td>${it.description}${it.method ? ' (' + it.method + ')' : ''}</td>
                        <td class="num">${it.type === 'charge' ? fmt(it.amount) : '-'}</td>
                        <td class="num">${it.type === 'payment' ? fmt(it.amount) : '-'}</td>
                      </tr>`).join('')
                    : `<tr><td colspan="4" style="text-align:center;color:#64748b;">Belum ada transaksi folio</td></tr>`;

                const w = window.open('', '_blank', 'width=900,height=720');
                w.document.write(`<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Guest Folio - ${g.full_name}</title>
<style>
  @page { size: A4; margin: 16mm; }
  body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 0; padding: 12px; font-size: 12px; }
  .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #065f46; padding-bottom: 10px; margin-bottom: 14px; }
  .header h1 { margin: 0; font-size: 18px; color: #065f46; }
  .header p { margin: 2px 0 0; font-size: 11px; color: #475569; }
  .badge { background: ${statusBg}; border: 1.5px solid ${statusColor}; color: ${statusColor}; padding: 6px 12px; font-weight: bold; font-size: 12px; border-radius: 6px; }
  .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 20px; margin-bottom: 14px; font-size: 12px; }
  table { width: 100%; border-collapse: collapse; margin-top: 8px; }
  th, td { border: 1px solid #cbd5e1; padding: 7px 10px; }
  th { background: #f1f5f9; text-transform: uppercase; font-size: 11px; text-align: left; }
  td.num, th.num { text-align: right; }
  .summary td { background: #f8fafc; }
  .balance-row td { font-weight: bold; background: #ecfdf5; font-size: 13px; }
  .actions { margin-top: 16px; text-align: right; }
  .actions button { padding: 8px 16px; background: #065f46; color: #fff; border: 0; border-radius: 6px; font-weight: bold; cursor: pointer; }
  @media print { .actions { display: none; } body { padding: 0; } }
</style>
</head>
<body>
  <div class="header">
    <div>
      <h1>PMS — Room Division Prodi Perhotelan</h1>
      <p>GUEST FOLIO (A4) — Otomatisasi Tagihan &amp; Pembayaran</p>
    </div>
    <div class="badge">STATUS: ${statusText}</div>
  </div>
  <div class="meta">
    <div><strong>Guest Name:</strong> ${g.full_name}</div>
    <div><strong>No. Folio:</strong> ${refCode}</div>
    <div><strong>ID / Passport:</strong> ${g.id_number || '-'}</div>
    <div><strong>Room:</strong> ${g.room_number || '-'}</div>
    <div><strong>Check-In / Out:</strong> ${g.check_in} — ${g.check_out}</div>
    <div><strong>Tanggal Cetak:</strong> ${today}</div>
  </div>
  <table>
    <thead>
      <tr>
        <th style="width:16%">Tanggal</th>
        <th>Keterangan Transaksi</th>
        <th class="num" style="width:20%">Charge (Debit)</th>
        <th class="num" style="width:20%">Payment (Kredit)</th>
      </tr>
    </thead>
    <tbody>
      ${rows}
      <tr class="summary"><td colspan="2"><strong>Subtotal Charges</strong></td><td class="num"><strong>${fmt(g.subtotal)}</strong></td><td class="num">-</td></tr>
      <tr class="summary"><td colspan="2">Service Charge (10%)</td><td class="num">${fmt(g.service)}</td><td class="num">-</td></tr>
      <tr class="summary"><td colspan="2">Pajak / Tax PB1 (11%)</td><td class="num">${fmt(g.tax)}</td><td class="num">-</td></tr>
      <tr class="summary"><td colspan="2"><strong>Grand Total</strong></td><td class="num"><strong>${fmt(g.grand_total)}</strong></td><td class="num"><strong>${fmt(g.payments)}</strong></td></tr>
      <tr class="balance-row"><td colspan="3">BALANCE (Sisa Tagihan)</td><td class="num">${fmt(g.balance)}</td></tr>
    </tbody>
  </table>
  <div class="actions">
    <button onclick="window.print()">Print / Save as PDF (A4)</button>
  </div>
</body>
</html>`);
                w.document.close();
            }

            function glPrintBill(raw, billNo) {
                const g = typeof raw === 'string' ? JSON.parse(raw) : raw;
                const titles = {
                    1: 'BILL 1 — PEMBAYARAN PERTAMA (DP)',
                    2: 'BILL 2 — PEMBAYARAN KEDUA',
                    3: 'BILL 3 — PELUNASAN'
                };
                const today = new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                const refCode = 'INV-' + billNo + '-' + Date.now().toString().slice(-6);

                const w = window.open('', '_blank', 'width=900,height=700');
                w.document.write(`<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>${titles[billNo]} - ${g.full_name}</title>
<style>
  @page { size: A4; margin: 16mm; }
  body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 0; padding: 12px; font-size: 12px; }
  .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #065f46; padding-bottom: 10px; margin-bottom: 14px; }
  .header h1 { margin: 0; font-size: 18px; color: #065f46; }
  .header p { margin: 2px 0 0; font-size: 11px; color: #475569; }
  .badge { background: #ecfdf5; border: 1px solid #065f46; color: #065f46; padding: 6px 10px; font-weight: bold; font-size: 11px; border-radius: 6px; }
  .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 20px; margin-bottom: 16px; font-size: 12px; }
  table { width: 100%; border-collapse: collapse; margin-top: 8px; }
  th, td { border: 1px solid #cbd5e1; padding: 8px 10px; }
  th { background: #f1f5f9; text-transform: uppercase; font-size: 11px; text-align: left; }
  td.num, th.num { text-align: right; }
  .balance-row td { font-weight: bold; background: #f8fafc; font-size: 13px; }
  .actions { margin-top: 16px; text-align: right; }
  @media print { .actions { display: none; } body { padding: 0; } }
</style>
</head>
<body>
  <div class="header">
    <div>
      <h1>PMS — Room Division Prodi Perhotelan</h1>
      <p>Guest Billing Statement (A4)</p>
    </div>
    <div class="badge">${titles[billNo]}</div>
  </div>
  <div class="meta">
    <div><strong>Guest Name:</strong> ${g.full_name}</div>
    <div><strong>No. Referensi:</strong> ${refCode}</div>
    <div><strong>ID / Passport:</strong> ${g.id_number || '-'}</div>
    <div><strong>Tanggal Cetak:</strong> ${today}</div>
    <div><strong>Phone:</strong> ${g.phone || '-'}</div>
    <div><strong>Email:</strong> ${g.email || '-'}</div>
  </div>
  <table>
    <thead>
      <tr>
        <th style="width:14%">Date</th>
        <th style="width:36%">Transaction Item</th>
        <th style="width:18%">No. Referensi</th>
        <th class="num" style="width:16%">Debit (Rp)</th>
        <th class="num" style="width:16%">Kredit (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>${today}</td>
        <td>${titles[billNo]}</td>
        <td>${refCode}</td>
        <td class="num">0</td>
        <td class="num">0</td>
      </tr>
      <tr><td style="height:26px"></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:26px"></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:26px"></td><td></td><td></td><td></td><td></td></tr>
      <tr class="balance-row">
        <td colspan="4" class="num">BALANCE</td>
        <td class="num">Rp 0</td>
      </tr>
    </tbody>
  </table>
  <div class="actions">
    <button onclick="window.print()" style="padding:8px 16px;background:#065f46;color:#fff;border:none;border-radius:6px;font-weight:bold;cursor:pointer;">Print / Save as PDF (A4)</button>
  </div>
</body>
</html>`);
                w.document.close();
            }

            document.addEventListener('DOMContentLoaded', glRender);
            </script>
</main>
    </div>
</div>

<script>
const TAB_TITLES = {
    'dashboard': 'Dashboard',
    'lecturer-attendance': 'Instructor Teaching Attendance',
    'room-rack': 'Room Available',
    'reservation': 'Reservasi & Check-In Tamu',
    'inhouse': 'In-House & Guest Folio',
    'reports': 'Cash Report & Keuangan',
    'master-data': 'Master Room & Tipe Rooms'
};

function _legacy_handleSidebarToggle() {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('mobileOverlay');
    if (!sb) return;
    if (window.innerWidth < 1024) {
        sb.classList.toggle('-translate-x-full');
        if (ov) ov.classList.toggle('hidden');
    } else {
        const willMinimize = !sb.classList.contains('is-minimized');
        sb.classList.toggle('is-minimized', willMinimize);
        try { localStorage.setItem('hms_sidebar_mini', willMinimize ? '1' : '0'); } catch (e) {}
        if (typeof cloSessionsdebarPopover === 'function') cloSessionsdebarPopover();
    }
}

function saveActiveTabState(tabName) {
    try {
        sessionStorage.setItem('hms_active_tab', tabName);
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tabName);
        window.history.replaceState({}, '', url.toString());
    } catch (e) {}
}

function switchTab(tabName) {
    saveActiveTabState(tabName);
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
    const target = document.getElementById('tab-' + tabName);
    if (target) target.classList.remove('hidden');

    document.querySelectorAll('.nav-btn').forEach(btn => {
        if (btn.dataset.tab === tabName) {
            btn.className = 'nav-btn w-full flex items-center justify-start gap-3 px-3.5 py-2.5 rounded-xl font-bold transition text-left bg-emerald-700 text-white shadow-sm';
        } else {
            btn.className = 'nav-btn w-full flex items-center justify-start gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800';
        }
    });

    const titleEl = document.getElementById('pageTitle');
    if (titleEl && TAB_TITLES[tabName]) titleEl.textContent = TAB_TITLES[tabName];

    if (window.innerWidth < 1024) {
        document.getElementById('sidebar')?.classList.add('-translate-x-full');
        document.getElementById('mobileOverlay')?.classList.add('hidden');
    }
}

function autofillGuest(sel) {
    if (!sel.value) return;
    const g = JSON.parse(sel.value);
    document.getElementById('g-full-name').value = g.full_name || '';
    document.getElementById('g-id-number').value = g.id_number || '';
    document.getElementById('g-phone').value = g.phone || '';
    document.getElementById('g-email').value = g.email || '';
    document.getElementById('g-preferences').value = g.preferences || '';
    showInstantToast('Data tamu ' + g.full_name + ' otomatis diisikan!');
}

function pickBookingSource(btn, val) {
    document.getElementById('res-source-input').value = val;
    document.querySelectorAll('.src-card').forEach(c => {
        c.className = 'src-card py-2 px-2 rounded-xl text-[11px] font-bold border border-slate-200 bg-white text-slate-600';
    });
    btn.className = 'src-card py-2 px-2 rounded-xl text-[11px] font-bold border-2 border-emerald-600 bg-emerald-50 text-emerald-900';
}

function pickRoomCard(btn, id, rate) {
    const inp = document.getElementById('res-room-input');
    inp.value = id;
    inp.dataset.rate = rate;
    document.querySelectorAll('.room-pick-card').forEach(c => {
        c.className = 'room-pick-card p-2.5 rounded-xl text-left border border-slate-200 bg-white text-slate-700 hover:border-emerald-400 transition';
    });
    btn.className = 'room-pick-card p-2.5 rounded-xl text-left border-2 border-emerald-600 bg-emerald-50 text-emerald-950 transition';
    updateRatePreview();
}

function pickPlanCard(btn, code, supp) {
    const inp = document.getElementById('res-plan-input');
    inp.value = code;
    inp.dataset.supp = supp;
    document.querySelectorAll('.plan-pick-card').forEach(c => {
        c.className = 'plan-pick-card p-2 rounded-xl text-left border border-slate-200 bg-white text-slate-700 transition';
    });
    btn.className = 'plan-pick-card p-2 rounded-xl text-left border-2 border-emerald-600 bg-emerald-50 text-emerald-950 transition';
    updateRatePreview();
}

function updateRatePreview() {
    const r = document.getElementById('res-room-input');
    const p = document.getElementById('res-plan-input');
    const o = document.getElementById('rate-preview-text');
    const tot = document.getElementById('rate-total-text');
    if (!r || !p || !o) return;

    const ratePerNight = parseFloat(r.dataset.rate || 0) + parseFloat(p.dataset.supp || 0);
    const dIn = document.getElementById('res-checkin-date')?.value;
    const dOut = document.getElementById('res-checkout-date')?.value;
    let nights = 1;
    if (dIn && dOut) {
        const diff = Math.round((new Date(dOut) - new Date(dIn)) / 86400000);
        nights = diff > 0 ? diff : 1;
    }

    o.innerHTML = '<span>Tarif Room (' + p.value + '):</span><span>Rp ' + ratePerNight.toLocaleString('id-ID') + ' / malam</span>';
    if (tot) {
        tot.innerHTML = '<span>Total Estimasi (' + nights + ' Malam):</span><span>Rp ' + (ratePerNight * nights).toLocaleString('id-ID') + '</span>';
    }
}

function pickFolioType(btn, val) {
    const form = btn.closest('form');
    form.querySelector('.folio-type-val').value = val;
    form.querySelectorAll('.ft-btn').forEach(b => {
        b.className = 'ft-btn py-1.5 px-2.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-600 transition';
    });
    btn.className = 'ft-btn py-1.5 px-2.5 rounded-lg text-xs font-bold border-2 border-emerald-600 bg-emerald-50 text-emerald-900 transition';

    const pmBox = form.querySelector('.pm-box');
    const ciBox = form.querySelector('.ci-inline-box');
    const descInp = form.querySelector('.folio-desc-input');
    if (val === 'payment') {
        pmBox?.classList.remove('hidden');
        ciBox?.classList.add('hidden');
        if (descInp && descInp.value === '') descInp.value = 'Room Bill Settlement';
    } else {
        pmBox?.classList.add('hidden');
        ciBox?.classList.remove('hidden');
        if (descInp && descInp.value === 'Room Bill Settlement') descInp.value = '';
    }
    calcFolioChange(form.querySelector('.folio-amount-input'));
}

function pickFolioPm(btn, val) {
    const wrap = btn.parentElement;
    wrap.querySelector('.folio-pm-val').value = val;
    wrap.querySelectorAll('.fpm-btn').forEach(b => {
        b.className = 'fpm-btn py-2 px-1 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700 hover:border-emerald-500 transition';
    });
    btn.className = 'fpm-btn py-2 px-1 rounded-xl text-xs font-extrabold border-2 border-emerald-600 bg-emerald-600 text-white shadow-xs transition';
}

function formatRibuanTitik(num) {
    if (!num && num !== 0) return '';
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function applyInlineChargeIndicator(sel) {
    if (!sel.value) return;
    const form = sel.closest('form');
    const opt = sel.options[sel.selectedIndex];
    const amt = parseFloat(sel.value || 0);
    const descInp = form.querySelector('.folio-desc-input');
    const dispInp = form.querySelector('.folio-amount-input');
    if (descInp) descInp.value = opt.dataset.name || '';
    if (dispInp) {
        dispInp.value = formatRibuanTitik(amt);
        formatAndCalcFolio(dispInp);
    }
}

function fillExactBalance(btn, balance) {
    const form = btn.closest('form');
    const inp = form.querySelector('.folio-amount-input');
    inp.value = formatRibuanTitik(balance);
    formatAndCalcFolio(inp);
}

function formatAndCalcFolio(inp) {
    if (!inp) return;
    const digits = inp.value.replace(/\D/g, '');
    const numericVal = digits ? parseInt(digits, 10) : 0;
    inp.value = digits ? formatRibuanTitik(numericVal) : '';

    const form = inp.closest('form');
    const rawInp = form.querySelector('.folio-amount-raw');
    if (rawInp) rawInp.value = numericVal > 0 ? numericVal : '';

    calcFolioChange(inp, numericVal);
}

function calcFolioChange(inp, overrideVal = null) {
    if (!inp) return;
    const form = inp.closest('form');
    const type = form.querySelector('.folio-type-val')?.value || 'payment';
    const balance = parseFloat(form.dataset.balance || 0);
    const val = overrideVal !== null ? overrideVal : parseInt((inp.value || '0').replace(/\D/g, ''), 10);
    const preview = form.querySelector('.folio-change-preview');
    if (!preview) return;

    if (type === 'charge') {
        preview.className = 'folio-change-preview p-2.5 rounded-xl bg-amber-50 border border-amber-300 text-xs font-extrabold flex items-center justify-between text-amber-950';
        preview.innerHTML = '<span>Tambahan Tagihan Baru:</span><span>+ Rp ' + formatRibuanTitik(val) + '</span>';
        return;
    }

    if (!val || val <= 0) {
        preview.className = 'folio-change-preview p-2.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold flex items-center justify-between text-slate-700';
        preview.innerHTML = '<span>Total Bill:</span><span>Rp ' + formatRibuanTitik(balance) + '</span>';
        return;
    }

    if (val > balance && balance > 0) {
        const change = val - balance;
        preview.className = 'folio-change-preview p-3 rounded-xl bg-emerald-600 text-white text-xs font-extrabold flex items-center justify-between shadow-sm';
        preview.innerHTML = '<span>KEMBALIAN TAMU:</span><span class="text-sm">Rp ' + formatRibuanTitik(change) + '</span>';
    } else if (val === balance) {
        preview.className = 'folio-change-preview p-2.5 rounded-xl bg-emerald-100 border border-emerald-300 text-xs font-extrabold flex items-center justify-between text-emerald-950';
        preview.innerHTML = '<span>✓ Status Pembayaran:</span><span>PAS LUNAS (Kembalian Rp 0)</span>';
    } else {
        const sisa = Math.max(0, balance - val);
        preview.className = 'folio-change-preview p-2.5 rounded-xl bg-amber-50 border border-amber-300 text-xs font-extrabold flex items-center justify-between text-amber-950';
        preview.innerHTML = '<span>Unpaid Balance:</span><span>Rp ' + formatRibuanTitik(sisa) + '</span>';
    }
}

async function instantRoomStatus(id, url, st) {
    const c = document.getElementById('room-card-' + id);
    const b = document.getElementById('room-badge-' + id);
    const a = document.querySelector('[data-room-actions="' + id + '"]');
    if (c && b) {
        if (st === 'vacant_clean') {
            c.className = 'p-4 rounded-2xl border bg-emerald-50/80 border-emerald-300 text-emerald-950 flex flex-col justify-between space-y-3 transition-colors duration-200';
            b.textContent = 'VACANT CLEAN';
            a?.querySelector('.btn-set-clean')?.classList.add('hidden');
            a?.querySelector('.btn-set-ooo')?.classList.remove('hidden');
        } else {
            c.className = 'p-4 rounded-2xl border bg-slate-100 border-slate-300 text-slate-700 flex flex-col justify-between space-y-3 transition-colors duration-200';
            b.textContent = 'OUT OF ORDER';
            a?.querySelector('.btn-set-ooo')?.classList.add('hidden');
            a?.querySelector('.btn-set-clean')?.classList.remove('hidden');
        }
    }
    await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ _method: 'PATCH', status: st })
    });
    await refreshAppView('room-rack');
    showInstantToast('Status kamar diperbarui!');
}

function toggleHmsLoader(show, title = 'Memproses Data...') {
    return;
    const loader = document.getElementById('hms-global-loader');
    const titleEl = document.getElementById('hms-loader-title');
    if (!loader) return;
    if (titleEl) titleEl.textContent = title;
    if (show) {
        loader.classList.remove('hidden');
        loader.classList.add('flex');
    } else {
        loader.classList.add('hidden');
        loader.classList.remove('flex');
    }
}

function showInstantToast(msg, isError = false) {
    let t = document.getElementById('hms-instant-toast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'hms-instant-toast';
        document.body.appendChild(t);
    }
    t.className = 'fixed bottom-5 right-5 left-5 sm:left-auto z-50 flex items-center gap-2.5 px-4 py-3 rounded-2xl shadow-2xl border text-xs font-bold text-white transition-all duration-300 ' + (isError ? 'bg-rose-700 border-rose-400' : 'bg-slate-900 border-amber-400/60');
    const logoHtml = '{{ asset('images/logo-hms.png') }}' !== '' ? '<img src="{{ asset('images/logo-hms.png') }}" class="w-6 h-6 object-contain shrink-0">' : '';
    t.innerHTML = logoHtml + '<span>' + msg + '</span>';
    t.style.opacity = '1';
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => { t.style.opacity = '0'; }, 3500);
}

async function refreshAppView(targetTab) {
    const freshRes = await fetch(window.location.pathname + '?_t=' + Date.now(), {
        cache: 'no-store',
        headers: { 'Cache-Control': 'no-cache' }
    });
    const freshHtml = await freshRes.text();
    const doc = new DOMParser().parseFromString(freshHtml, 'text/html');

    const newMain = doc.querySelector('main');
    const curMain = document.querySelector('main');
    if (newMain && curMain) curMain.innerHTML = newMain.innerHTML;

    const newAside = doc.querySelector('aside');
    const curAside = document.querySelector('aside');
    if (newAside && curAside) curAside.innerHTML = newAside.innerHTML;

    switchTab(targetTab);
    updateRatePreview();
}

document.addEventListener('submit', async function(e) {
    const form = e.target;
    if (!form || form.method.toUpperCase() !== 'POST' || form.dataset.noAjax === 'true') return;
    e.preventDefault();

    const submitter = e.submitter || form.querySelector('button[type="submit"], button:not([type])');
    if (submitter) submitter.disabled = true;

    const activePanel = document.querySelector('.tab-panel:not(.hidden)');
    let targetTab = activePanel ? activePanel.id.replace('tab-', '') : 'dashboard';
    let loaderText = 'Menyimpan Data...';

    if (submitter && submitter.value === 'checkin_now') {
        targetTab = 'inhouse';
        loaderText = 'Memproses Check-In Tamu...';
    } else if (submitter && submitter.value === 'reserve') {
        targetTab = 'dashboard';
        loaderText = 'Menyimpan Reservasi...';
    } else if (form.action.includes('/checkin') && !form.action.includes('lecturer')) {
        targetTab = 'inhouse';
        loaderText = 'Memproses Check-In Tamu...';
    } else if (form.action.includes('/checkout') && !form.action.includes('lecturer')) {
        targetTab = 'dashboard';
        loaderText = 'Menyelesaikan Check-Out...';
    } else if (form.action.includes('lecturer-attendance')) {
        targetTab = 'lecturer-attendance';
        loaderText = 'Mencatat Instructor Attendance...';
    }

    // Overlay loading dinonaktifkan agar simpan terasa ringan tanpa nge-blok layar
    // toggleHmsLoader(true, loaderText);

    try {
        const fd = new FormData(form);
        if (submitter && submitter.name) fd.append(submitter.name, submitter.value);

        const res = await fetch(form.action, {
            method: 'POST',
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const errBox = doc.querySelector('#hms-error-alert');
        if (!res.ok || errBox) {
            toggleHmsLoader(false);
            showInstantToast(errBox ? errBox.textContent.trim() : 'Gagal menyimpan data.', true);
            if (submitter) submitter.disabled = false;
            return;
        }

        await refreshAppView(targetTab);
        toggleHmsLoader(false);
        const okBox = doc.querySelector('.bg-emerald-50');
        showInstantToast(okBox ? okBox.textContent.trim() : 'Data tersimpan & Dashboard diperbarui!');
    } catch (err) {
        toggleHmsLoader(false);
        showInstantToast('Terjadi gangguan koneksi.', true);
        if (submitter) submitter.disabled = false;
    }
});

document.addEventListener('DOMContentLoaded', () => {
    updateRatePreview();
    setTimeout(() => toggleHmsLoader(false), 350);
});
function setLecturerPreset(totalMins) {
    const h = Math.floor(totalMins / 60);
    const m = totalMins % 60;
    document.getElementById('lec-dur-hours').value = h;
    document.getElementById('lec-dur-mins').value = m;
    updateLecturerDurPreview();
}

function updateLecturerDurPreview() {
    const h = parseInt(document.getElementById('lec-dur-hours')?.value || 0, 10);
    const m = parseInt(document.getElementById('lec-dur-mins')?.value || 0, 10);
    const total = (h * 60) + m;
    const prev = document.getElementById('lec-dur-preview');
    if (prev) {
        if (total <= 0) {
            prev.textContent = '0 Menit';
        } else if (h > 0 && m > 0) {
            prev.textContent = `${total} Menit (${h} hrs ${m} Menit)`;
        } else if (h > 0) {
            prev.textContent = `${total} Menit (${h} hrs)`;
        } else {
            prev.textContent = `${total} Menit`;
        }
    }
}

function syncLecturerDurationFromTimes() {
    const inVal = document.getElementById('lec-checkin-time')?.value;
    const outVal = document.getElementById('lec-checkout-time')?.value;
    if (!inVal || !outVal) return;
    const [ih, im] = inVal.split(':').map(Number);
    const [oh, om] = outVal.split(':').map(Number);
    let diff = (oh * 60 + om) - (ih * 60 + im);
    if (diff < 0) diff += 1440;
    if (diff > 0) {
        setLecturerPreset(diff);
    }
}
function setLecturerPreset(totalMins) {
    const h = Math.floor(totalMins / 60);
    const m = totalMins % 60;
    document.getElementById('lec-dur-hours').value = h;
    document.getElementById('lec-dur-mins').value = m;
    updateLecturerDurPreview(true);
}

function updateLecturerDurPreview(autoFillOut = false) {
    const h = parseInt(document.getElementById('lec-dur-hours')?.value || 0, 10);
    const m = parseInt(document.getElementById('lec-dur-mins')?.value || 0, 10);
    const total = (h * 60) + m;
    const prev = document.getElementById('lec-dur-preview');
    if (prev) {
        if (total <= 0) {
            prev.textContent = '0 Menit';
        } else if (h > 0 && m > 0) {
            prev.textContent = `${h} hrs ${m} Menit (${total} Menit)`;
        } else if (h > 0) {
            prev.textContent = `${h} hrs (${total} Menit)`;
        } else {
            prev.textContent = `${total} Menit`;
        }
    }
    if (autoFillOut && total > 0) {
        syncEndTimeFromDuration();
    }
}

function syncEndTimeFromDuration() {
    const inVal = document.getElementById('lec-checkin-time')?.value;
    const outEl = document.getElementById('lec-checkout-time');
    if (!inVal || !outEl) return;
    const h = parseInt(document.getElementById('lec-dur-hours')?.value || 0, 10);
    const m = parseInt(document.getElementById('lec-dur-mins')?.value || 0, 10);
    const total = (h * 60) + m;
    if (total <= 0) return;
    const [ih, im] = inVal.split(':').map(Number);
    const endTotal = ((ih * 60) + im + total) % 1440;
    const eh = String(Math.floor(endTotal / 60)).padStart(2, '0');
    const em = String(endTotal % 60).padStart(2, '0');
    outEl.value = `${eh}:${em}`;
}

function syncLecturerDurationFromTimes() {
    const inVal = document.getElementById('lec-checkin-time')?.value;
    const outVal = document.getElementById('lec-checkout-time')?.value;
    if (!inVal || !outVal) return;
    const [ih, im] = inVal.split(':').map(Number);
    const [oh, om] = outVal.split(':').map(Number);
    let diff = (oh * 60 + om) - (ih * 60 + im);
    if (diff < 0) diff += 1440;
    if (diff > 0) {
        const h = Math.floor(diff / 60);
        const m = diff % 60;
        document.getElementById('lec-dur-hours').value = h;
        document.getElementById('lec-dur-mins').value = m;
        updateLecturerDurPreview(false);
    }
}

setInterval(() => {
    document.querySelectorAll('[data-realtime-start]').forEach(el => {
        const start = new Date(el.getAttribute('data-realtime-start'));
        if (isNaN(start.getTime())) return;
        const diffSec = Math.max(0, Math.floor((Date.now() - start.getTime()) / 1000));
        const hrs = Math.floor(diffSec / 3600);
        const mins = Math.floor((diffSec % 3600) / 60);
        const secs = diffSec % 60;
        el.textContent = `⏱️ Berjalan realtime: ${hrs > 0 ? hrs + ' hrs ' : ''}${mins} menit ${secs} detik`;
    });
}, 1000);
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const requestedTab = urlParams.get('tab') || sessionStorage.getItem('hms_active_tab');
    if (requestedTab && typeof switchTab === 'function') {
        switchTab(requestedTab);
    }
});
</script>

{{-- ==================== MODAL KONFIRMASI HAPUS CUSTOM (TENGAH LAYAR) ==================== --}}
<div id="hms-delete-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition-opacity"><div id="hms-delete-modal-card" class="bg-white w-full max-w-md rounded-3xl border border-slate-200 shadow-2xl p-6 space-y-4 transform transition-all scale-95 opacity-0"><div class="flex items-start gap-3.5"><div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl shrink-0"></div>
            <div class="space-y-1"><h3 id="hms-del-title" class="text-base font-extrabold text-slate-900">Confirm Delete Data</h3>
                <p id="hms-del-msg" class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus data ini secara permanen? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100"><button type="button" id="hms-del-cancel" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition">Batal
            </button>
            <button type="button" id="hms-del-confirm" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition">Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    let pendingDeleteForm = null;
    let pendingSubmitter = null;

    function openHmsDeleteModal(form, submitter) {
        const modal = document.getElementById('hms-delete-modal');
        const card = document.getElementById('hms-delete-modal-card');
        const titleEl = document.getElementById('hms-del-title');
        const msgEl = document.getElementById('hms-del-msg');
        const confirmBtn = document.getElementById('hms-del-confirm');

        if (!modal || !card) return;
        pendingDeleteForm = form;
        pendingSubmitter = submitter || null;

        const customTitle = form.getAttribute('data-confirm-title');
        const customMsg = form.getAttribute('data-confirm-message');
        const customBtn = form.getAttribute('data-confirm-btn');

        // Deteksi konteks baris/kartu terdekat jika tidak ada atribut khusus
        let itemLabel = '';
        const tr = form.closest('tr');
        if (tr) {
            const firstInput = tr.querySelector('input[type="text"], input[name="name"], input[name="room_number"]');
            if (firstInput && firstInput.value) {
                itemLabel = firstInput.value.trim();
            } else {
                const firstCell = tr.querySelector('td');
                if (firstCell) itemLabel = firstCell.textContent.replace(/\s+/g, ' ').trim().slice(0, 60);
            }
        }

        titleEl.textContent = customTitle || (itemLabel ? `Hapus "${itemLabel}"?` : 'Confirm Delete Data?');
        msgEl.textContent = customMsg || (itemLabel
            ? `Data "${itemLabel}" akan dihapus permanen dari sistem HMS. Lanjutkan penghapusan?`
            : 'Data yang dipilih akan dihapus permanen dari sistem HMS. Apakah Anda yakin ingin melanjutkan?');
        confirmBtn.textContent = customBtn || 'Ya, Hapus';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            card.classList.remove('scale-95', 'opacity-0');
            card.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeHmsDeleteModal() {
        const modal = document.getElementById('hms-delete-modal');
        const card = document.getElementById('hms-delete-modal-card');
        if (!modal || !card) return;
        card.classList.remove('scale-100', 'opacity-100');
        card.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 140);
    }

    // Intercept fase capture sebelum AJAX submit handler agar semua form DELETE / konfirmasi muncul di tengah layar
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.dataset.hmsConfirmed === '1') {
            delete form.dataset.hmsConfirmed;
            return;
        }
        const methodInput = form.querySelector('input[name="_method"]');
        const isDelete = (methodInput && methodInput.value.toUpperCase() === 'DELETE') || form.hasAttribute('data-confirm-title');
        if (isDelete) {
            e.preventDefault();
            e.stopImmediatePropagation();
            openHmsDeleteModal(form, e.submitter);
        }
    }, true);

    document.addEventListener('DOMContentLoaded', function () {
        const cancelBtn = document.getElementById('hms-del-cancel');
        const confirmBtn = document.getElementById('hms-del-confirm');
        const modal = document.getElementById('hms-delete-modal');

        if (cancelBtn) cancelBtn.addEventListener('click', () => {
            pendingDeleteForm = null;
            pendingSubmitter = null;
            closeHmsDeleteModal();
        });

        if (modal) modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                pendingDeleteForm = null;
                pendingSubmitter = null;
                closeHmsDeleteModal();
            }
        });

        if (confirmBtn) confirmBtn.addEventListener('click', () => {
            const form = pendingDeleteForm;
            const submitter = pendingSubmitter;
            pendingDeleteForm = null;
            pendingSubmitter = null;
            closeHmsDeleteModal();
            if (form) {
                form.dataset.hmsConfirmed = '1';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit(submitter || undefined);
                } else {
                    form.submit();
                }
            }
        });
    });
})();
</script>
<style>
    @media (min-width: 1024px) {
        #sidebar.is-minimized {
            width: 5.25rem !important;
            min-width: 5.25rem !important;
        }
        #sidebar.is-minimized .sidebar-label,
        #sidebar.is-minimized .sidebar-badge,
        #sidebar.is-minimized .sidebar-info-box,
        #sidebar.is-minimized .reset-btn-text {
            display: none !important;
        }
        #sidebar.is-minimized .sidebar-mini-icon {
            display: inline-block !important;
        }
        #sidebar.is-minimized .sidebar-group-btn {
            justify-content: center !important;
            padding-left: 0.35rem !important;
            padding-right: 0.35rem !important;
            gap: 2px !important;
        }
        #sidebar.is-minimized .sidebar-chevron {
            transform: rotate(-90deg) !important;
            width: 0.75rem !important;
            height: 0.75rem !important;
        }
        #sidebar.is-minimized .nav-btn {
            justify-content: center !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        #sidebar.is-minimized #sidebar-collapse-icon {
            transform: rotate(180deg) !important;
        }
    }
</style>

<!-- Floating Popover untuk Subjudul saat Sidebar Dikecilkan -->
<div id="sidebar-mini-popover" class="hidden fixed z-[9999] w-60 rounded-2xl bg-emerald-950/95 backdrop-blur-md border border-emerald-700/80 shadow-2xl p-2.5 text-sm text-white"><div id="sidebar-popover-title" class="px-2.5 py-1.5 mb-1.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-300 border-b border-emerald-800/80"></div>
    <div id="sidebar-popover-items" class="space-y-1"></div>
</div>

<script>
window.toggleDesktopSidebarMini = function() {
    const sb = document.getElementById('sidebar');
    if (!sb) return;
    const willMinimize = !sb.classList.contains('is-minimized');
    sb.classList.toggle('is-minimized', willMinimize);
    try { localStorage.setItem('hms_sidebar_mini', willMinimize ? '1' : '0'); } catch (e) {}
    window.cloSessionsdebarPopover();
};

window.cloSessionsdebarPopover = function() {
    const pop = document.getElementById('sidebar-mini-popover');
    if (pop) pop.classList.add('hidden');
};

window.toggleSidebarGroup = function(groupName, btnEl) {
    const sb = document.getElementById('sidebar');
    const group = document.querySelector('.sidebar-group[data-group="' + groupName + '"]');
    if (!group) return;

    const isMini = sb && sb.classList.contains('is-minimized') && window.innerWidth >= 1024;

    // Saat sidebar dikecilkan: buka floating popover berisi seluruh item di subjudul tersebut
    if (isMini && btnEl) {
        const pop = document.getElementById('sidebar-mini-popover');
        const popTitle = document.getElementById('sidebar-popover-title');
        const popItems = document.getElementById('sidebar-popover-items');
        if (!pop || !popTitle || !popItems) return;

        if (!pop.classList.contains('hidden') && pop.dataset.activeGroup === groupName) {
            window.cloSessionsdebarPopover();
            return;
        }

        pop.dataset.activeGroup = groupName;
        popTitle.textContent = btnEl.getAttribute('title') || groupName;
        popItems.innerHTML = '';

        const itemsContainer = group.querySelector('.sidebar-group-items');
        if (itemsContainer) {
            Array.from(itemsContainer.children).forEach(function(item) {
                const clone = item.cloneNode(true);
                clone.querySelectorAll('.sidebar-label, .sidebar-badge').forEach(function(el) {
                    el.style.setProperty('display', 'inline-block', 'important');
                });
                clone.classList.remove('justify-center');
                clone.classList.add('w-full', 'flex', 'items-center', 'gap-2.5', 'px-3', 'py-2', 'rounded-xl', 'text-left');
                clone.addEventListener('click', function() { window.cloSessionsdebarPopover(); });
                popItems.appendChild(clone);
            });
        }

        const rect = btnEl.getBoundingClientRect();
        pop.style.left = (rect.right + 10) + 'px';
        pop.style.top = Math.min(rect.top, window.innerHeight - 240) + 'px';
        pop.classList.remove('hidden');
        return;
    }

    // Saat sidebar lebar normal: buka/tutup accordion subjudul
    const items = group.querySelector('.sidebar-group-items');
    const chevron = group.querySelector('.sidebar-chevron');
    if (!items) return;

    const isCurrentlyHidden = items.classList.contains('hidden');
    items.classList.toggle('hidden', !isCurrentlyHidden);
    if (chevron) {
        chevron.classList.toggle('rotate-180', isCurrentlyHidden);
    }

    try {
        const state = JSON.parse(localStorage.getItem('hms_sidebar_groups') || '{}');
        state[groupName] = isCurrentlyHidden;
        localStorage.setItem('hms_sidebar_groups', JSON.stringify(state));
    } catch (e) {}
};

// Inisialisasi langsung saat DOM siap
(function initDynamicSidebar() {
    const sb = document.getElementById('app-sidebar') || document.getElementById('sidebar');
    try {
        if (sb && localStorage.getItem('hms_sidebar_mini') === '1' && window.innerWidth >= 1024) {
            sb.classList.add('sidebar-mini');
        }
        const savedGroups = JSON.parse(localStorage.getItem('hms_sidebar_groups') || '{}');
        document.querySelectorAll('.sidebar-group').forEach(function(group) {
            const name = group.dataset.group;
            const items = group.querySelector('.sidebar-group-items');
            const chevron = group.querySelector('.sidebar-chevron');
            if (savedGroups[name] === false && items) {
                items.classList.add('hidden');
                if (chevron) chevron.classList.remove('rotate-180');
            }
        });
    } catch (e) {}

    document.addEventListener('click', function(e) {
        const pop = document.getElementById('sidebar-mini-popover');
        if (!pop || pop.classList.contains('hidden')) return;
        if (!pop.contains(e.target) && !e.target.closest('.sidebar-group-btn')) {
            if (typeof window.cloSessionsdebarPopover === 'function') window.cloSessionsdebarPopover();
        }
    });
})();

/* HASH_TAB_SYNC */
window.addEventListener('DOMContentLoaded', function() {
    const h = window.location.hash.replace('#', '');
    if (h && typeof switchTab === 'function' && document.querySelector('[data-tab="' + h + '"]')) {
        switchTab(h);
    }
});

/* AUTO_OPEN_FO_GROUP */
const _origSwitchTab = typeof switchTab === 'function' ? switchTab : null;
if (_origSwitchTab) {
    window.switchTab = function(tabName) {
        _origSwitchTab(tabName);
        const btn = document.querySelector('#app-sidebar [data-tab="' + tabName + '"]');
        const grp = btn ? btn.closest('.sidebar-group') : null;
        if (grp) {
            const items = grp.querySelector('.sidebar-group-items');
            const chev = grp.querySelector('.sidebar-chevron');
            if (items && items.classList.contains('hidden')) {
                items.classList.remove('hidden');
                if (chev) chev.classList.add('rotate-180');
            }
        }
    };
}
</script>

@if(!auth()->user()->isMaster())
<script>
/* BLOCK_STUDENT_MASTER_TAB */
document.addEventListener('DOMContentLoaded', function() {
    const secMaster = document.getElementById('section-master-data') || document.getElementById('tab-master-data');
    if (secMaster) secMaster.remove();
    if (window.location.hash === '#master-data' || window.location.search.includes('master-data')) {
        if (typeof switchTab === 'function') switchTab('dashboard');
    }
});
/* LIVE_LECTURER_STOPWATCH */
setInterval(function() {
    const nowSec = Math.floor(Date.now() / 1000);
    const clk = document.getElementById('live-monitor-clock');
    if (clk) {
        const d = new Date();
        clk.textContent = d.toTimeString().slice(0, 8) + ' WIB';
    }
    document.querySelectorAll('.live-stopwatch').forEach(function(el) {
        const startTs = parseInt(el.dataset.startTs || '0', 10);
        if (!startTs) return;
        const diff = Math.max(0, nowSec - startTs);
        const h = Math.floor(diff / 3600);
        const m = Math.floor((diff % 3600) / 60);
        const s = diff % 60;
        const pad = n => String(n).padStart(2, '0');
        const txt = (h > 0 ? h + 'j ' : '') + pad(m) + 'm ' + pad(s) + 'd';
        const span = el.querySelector('.sw-text');
        if (span) span.textContent = txt;
    });
}, 1000);
</script>
@endif

<!-- MASTER_UNIFIED_SIDEBAR_V2 -->
<style>
    @media (min-width: 1024px) {
        #app-sidebar.sidebar-mini { width: 5.25rem !important; }
        #app-sidebar.sidebar-mini .sidebar-label,
        #app-sidebar.sidebar-mini .sidebar-badge,
        #app-sidebar.sidebar-mini .sidebar-chevron,
        #app-sidebar.sidebar-mini .sidebar-info-box,
        #app-sidebar.sidebar-mini .reset-btn-text { display: none !important; }
        #app-sidebar.sidebar-mini .sidebar-mini-icon { display: inline-block !important; }
        #app-sidebar.sidebar-mini .nav-btn,
        #app-sidebar.sidebar-mini .hk-nav-btn,
        #app-sidebar.sidebar-mini .sidebar-group-btn { justify-content: center !important; padding-left: 0.5rem !important; padding-right: 0.5rem !important; }
    }
</style>
<script>
(function() {
    function getSidebarEl() {
        return document.getElementById('app-sidebar') || document.getElementById('sidebar');
    }
    function ensureBackdrop() {
        let ov = document.getElementById('sidebar-backdrop') || document.getElementById('sidebar-overlay');
        if (!ov) {
            ov = document.createElement('div');
            ov.id = 'sidebar-backdrop';
            ov.className = 'fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden';
            ov.addEventListener('click', function() { window.handleSidebarToggle(false); });
            document.body.appendChild(ov);
        }
        return ov;
    }

    window.toggleDesktopSidebarMini = function() {
        const sb = getSidebarEl();
        if (!sb) return;
        const isMini = sb.classList.toggle('sidebar-mini');
        const ic = document.getElementById('sidebar-collapse-icon');
        if (ic) ic.classList.toggle('rotate-180', isMini);
        try { localStorage.setItem('hms_sidebar_mini', isMini ? '1' : '0'); } catch (e) {}
    };

    window.handleSidebarToggle = function(forceState) {
        const sb = getSidebarEl();
        if (!sb) return;
        if (window.innerWidth >= 1024) {
            window.toggleDesktopSidebarMini();
            return;
        }
        const ov = ensureBackdrop();
        const willOpen = typeof forceState === 'boolean' ? forceState : sb.classList.contains('-translate-x-full');
        sb.classList.toggle('-translate-x-full', !willOpen);
        ov.classList.toggle('hidden', !willOpen);
    };

    window.toggleSidebarGroup = function(groupName, btn) {
        const sb = getSidebarEl();
        if (sb && sb.classList.contains('sidebar-mini') && window.innerWidth >= 1024) {
            window.toggleDesktopSidebarMini();
        }
        const grp = btn ? btn.closest('.sidebar-group') : document.querySelector('.sidebar-group[data-group="' + groupName + '"]');
        if (!grp) return;
        const items = grp.querySelector('.sidebar-group-items');
        const chev = grp.querySelector('.sidebar-chevron');
        if (!items) return;
        const willOpen = items.classList.contains('hidden');
        items.classList.toggle('hidden', !willOpen);
        if (chev) chev.classList.toggle('rotate-180', willOpen);
        try {
            const state = JSON.parse(localStorage.getItem('hms_sidebar_groups') || '{}');
            state[groupName] = willOpen;
            localStorage.setItem('hms_sidebar_groups', JSON.stringify(state));
        } catch (e) {}
    };

    function applyInitialSidebarState() {
        const sb = getSidebarEl();
        const ic = document.getElementById('sidebar-collapse-icon');
        try {
            if (sb && localStorage.getItem('hms_sidebar_mini') === '1' && window.innerWidth >= 1024) {
                sb.classList.add('sidebar-mini');
                if (ic) ic.classList.add('rotate-180');
            }
        } catch (e) {}
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', applyInitialSidebarState);
    } else {
        applyInitialSidebarState();
    }
})();
</script>
{{-- ==================== MODAL KONFIRMASI AKSI / CHECK-OUT (TENGAH LAYAR) ==================== --}}
<div id="hms-action-confirm-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition-opacity"><div id="hms-action-confirm-card" class="bg-white w-full max-w-md rounded-3xl border border-slate-200 shadow-2xl p-6 space-y-4 transform transition-all scale-95 opacity-0"><div class="flex items-start gap-3.5"><div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl shrink-0">⏹️
            </div>
            <div class="space-y-1"><h3 id="hms-act-title" class="text-base font-extrabold text-slate-900">Konfirmasi Check-Out Mengajar</h3>
                <p id="hms-act-msg" class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menyelesaikan Sessions mengajar ini?
                </p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100"><button type="button" id="hms-act-cancel" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">Batal
            </button>
            <button type="button" id="hms-act-confirm" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">Ya, Check-Out Sekarang
            </button>
        </div>
    </div>
</div>
<script>
(function() {
    let pendingActionForm = null;

    function openCenterConfirmModal(form, message) {
        const modal = document.getElementById('hms-action-confirm-modal');
        const card = document.getElementById('hms-action-confirm-card');
        const msgEl = document.getElementById('hms-act-msg');
        if (!modal || !card) {
            form.submit();
            return;
        }
        pendingActionForm = form;
        if (msgEl) msgEl.textContent = message;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            card.classList.remove('scale-95', 'opacity-0');
            card.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeCenterConfirmModal() {
        const modal = document.getElementById('hms-action-confirm-modal');
        const card = document.getElementById('hms-action-confirm-card');
        pendingActionForm = null;
        if (!modal || !card) return;
        card.classList.remove('scale-100', 'opacity-100');
        card.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 150);
    }

    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form && form.dataset && form.dataset.confirmCheckout) {
            e.preventDefault();
            e.stopPropagation();
            openCenterConfirmModal(form, form.dataset.confirmCheckout);
        }
    }, true);

    document.addEventListener('DOMContentLoaded', function() {
        const cancelBtn = document.getElementById('hms-act-cancel');
        const confirmBtn = document.getElementById('hms-act-confirm');
        const modal = document.getElementById('hms-action-confirm-modal');

        if (cancelBtn) cancelBtn.addEventListener('click', closeCenterConfirmModal);
        if (modal) modal.addEventListener('click', function(e) {
            if (e.target === modal) closeCenterConfirmModal();
        });
        if (confirmBtn) confirmBtn.addEventListener('click', function() {
            if (pendingActionForm) {
                const f = pendingActionForm;
                delete f.dataset.confirmCheckout;
                closeCenterConfirmModal();
                f.submit();
            }
        });
    });
})();
</script>



<!-- HMS_STACKED_TOAST_V5 -->
<style>
    @keyframes hmsStackBar {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }
    #hms-toast-stack {
        position: fixed;
        top: 1.15rem;
        right: 1.15rem;
        z-index: 999999;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        width: min(92vw, 25rem);
        pointer-events: none;
    }
    .hms-stack-item {
        pointer-events: auto;
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        backdrop-filter: blur(12px);
        box-shadow: 0 14px 28px -6px rgba(15, 23, 42, 0.22), 0 4px 10px -3px rgba(15, 23, 42, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.25);
        opacity: 0;
        transform: translateX(115%) scale(0.96);
        transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.32s ease;
    }
    .hms-stack-item.hms-in {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
    .hms-stack-item.hms-out {
        opacity: 0;
        transform: translateX(115%) scale(0.95);
    }
    .hms-stack-item.hms-success {
        background: rgba(6, 78, 59, 0.96);
        color: #ecfdf5;
        border-color: rgba(52, 211, 153, 0.45);
    }
    .hms-stack-item.hms-error {
        background: rgba(136, 19, 55, 0.96);
        color: #fff1f2;
        border-color: rgba(251, 113, 133, 0.45);
    }
    .hms-stack-progress {
        position: absolute;
        left: 0;
        bottom: 0;
        height: 3px;
        width: 100%;
        transform-origin: left center;
        background: currentColor;
        opacity: 0.55;
        animation: hmsStackBar 3.6s linear forwards;
    }
    .hms-stack-item:hover .hms-stack-progress {
        animation-play-state: paused;
    }
</style>
<script>
(function() {
    function getStackContainer() {
        let box = document.getElementById('hms-toast-stack');
        if (!box) {
            box = document.createElement('div');
            box.id = 'hms-toast-stack';
            document.body.appendChild(box);
        }
        return box;
    }

    window.hmsToast = function(message, type) {
        const cleanMsg = String(message || '').replace(/^[✓✔\s]+/, '').trim();
        if (!cleanMsg) return;

        const kind = type === 'error' ? 'error' : 'success';
        const stack = getStackContainer();

        while (stack.children.length >= 5) {
            stack.removeChild(stack.firstElementChild);
        }

        const item = document.createElement('div');
        item.className = 'hms-stack-item hms-' + kind;

        const iconBg = kind === 'error'
            ? 'bg-rose-500/25 text-rose-200 border-rose-400/40'
            : 'bg-emerald-400/25 text-emerald-200 border-emerald-400/40';
        const iconChar = kind === 'error' ? '!' : '✓';
        const titleText = kind === 'error' ? 'Warning' : 'Success';

        item.innerHTML =
            '<div class="w-7 h-7 rounded-full border flex items-center justify-center text-xs font-black shrink-0 mt-0.5 ' + iconBg + '">' + iconChar + '</div>' +
            '<div class="flex-1 min-w-0 pr-1">' +
                '<div class="text-[11px] font-extrabold uppercase tracking-wider opacity-80">' + titleText + '</div>' +
                '<div class="text-xs font-semibold leading-snug mt-0.5 break-words">' + cleanMsg + '</div>' +
            '</div>' +
            '<button type="button" aria-label="Close" class="text-xs opacity-65 hover:opacity-100 font-bold px-1 cursor-pointer">✕</button>' +
            '<div class="hms-stack-progress"></div>';

        stack.appendChild(item);

        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                item.classList.add('hms-in');
            });
        });

        let remaining = 3600;
        let startedAt = Date.now();
        let timerId = null;

        function dismiss() {
            if (item.dataset.closing === '1') return;
            item.dataset.closing = '1';
            clearTimeout(timerId);
            item.classList.remove('hms-in');
            item.classList.add('hms-out');
            setTimeout(function() { if (item.parentNode) item.remove(); }, 360);
        }

        function startTimer() {
            startedAt = Date.now();
            timerId = setTimeout(dismiss, remaining);
        }

        item.addEventListener('mouseenter', function() {
            clearTimeout(timerId);
            remaining = Math.max(400, remaining - (Date.now() - startedAt));
        });
        item.addEventListener('mouseleave', startTimer);
        item.querySelector('button').addEventListener('click', dismiss);

        startTimer();
    };

    // HANYA ambil elemen eksplisit [data-hms-flash] (hasil session Laravel), TIDAK memindai kartu statistik halaman!
    function initExplicitFlashOnly() {
        document.querySelectorAll('[data-hms-flash]').forEach(function(el) {
            if (el.dataset.convertedToast === '1') return;
            el.dataset.convertedToast = '1';
            const cls = typeof el.className === 'string' ? el.className : '';
            const type = (cls.includes('rose') || cls.includes('red')) ? 'error' : 'success';
            const text = (el.textContent || '').trim();
            el.remove();
            if (text) window.hmsToast(text, type);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initExplicitFlashOnly);
    } else {
        initExplicitFlashOnly();
    }
})();
</script>
{{-- MODAL_RESERVASI_ROOM_RACK --}}
<div id="pms-rack-modal" class="fixed inset-0 z-[90] hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Input Reservasi Cepat — Room <span id="rack-modal-room-num" class="text-emerald-800">-</span></h3>
                <p id="rack-modal-rts" class="text-xs text-slate-500">Indikator RTS: -</p>
            </div>
            <button type="button" onclick="closeRackModal()" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">Tutup</button>
        </div>
        <div class="space-y-3 text-xs">
            <p class="text-slate-600 leading-relaxed">Room ini siap jual. Lanjutkan ke form <strong>Reservasi &amp; Check-In</strong> dengan kamar ini otomatis terpilih?</p>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeRackModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                <button type="button" onclick="goToReservationFromRack()" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold">Pilih Room &amp; Input Reservasi</button>
            </div>
        </div>
    </div>
</div>
<script>
    let _selectedRackRoomId = null;
    function openRackModal(roomId, roomNum, rtsPrice) {
        _selectedRackRoomId = roomId;
        document.getElementById('rack-modal-room-num').textContent = roomNum;
        document.getElementById('rack-modal-rts').textContent = 'Room siap jual — harga diinput manual di form reservasi.';
        const m = document.getElementById('pms-rack-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeRackModal() {
        const m = document.getElementById('pms-rack-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function goToReservationFromRack() {
        closeRackModal();
        if (typeof switchTab === 'function') switchTab('reservation');
        if (_selectedRackRoomId) {
            const cardBtn = Array.from(document.querySelectorAll('#tab-reservation .room-pick-card')).find(btn => (btn.getAttribute('onclick') || '').includes("'" + _selectedRackRoomId + "'"));
            if (cardBtn) {
                cardBtn.click();
                const customRate = document.getElementById('custom-room-rate');
                if (customRate) customRate.focus();
            }
        }
    }
</script>
<script id="pms-manual-rate-override">
document.addEventListener('DOMContentLoaded', function () {
    const origUpdate = window.updateRatePreview;
    window.updateRatePreview = function () {
        const customInput = document.getElementById('custom-room-rate');
        const manualRate = customInput && customInput.value !== '' ? parseFloat(customInput.value) || 0 : 0;

        // Hitung jumlah malam
        const dIn = document.getElementById('res-checkin-date')?.value;
        const dOut = document.getElementById('res-checkout-date')?.value;
        let nights = 1;
        if (dIn && dOut) {
            const diff = Math.round((new Date(dOut) - new Date(dIn)) / 86400000);
            if (diff > 0) nights = diff;
        }

        // Cek tambahan paket RB (jika dipilih)
        let extra = 0;
        const selectedPlan = document.getElementById('res-plan-input');
        if (selectedPlan) {
            const supp = parseFloat(selectedPlan.dataset.supp || 0);
            extra = supp > 0 ? supp : ((selectedPlan.value || '').toUpperCase() === 'RB' ? 75000 : 0);
        }

        const perNight = manualRate + extra;
        const total = perNight * nights;

        const fmt = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

        // Update teks di kotak hitam estimasi (cari elemen yang menampilkan Rp .../malam & total)
        document.querySelectorAll('#tab-reservation .bg-slate-900, #tab-reservation [class*="bg-slate-9"]').forEach(box => {
            const spans = box.querySelectorAll('span, div');
            spans.forEach(el => {
                if (el.children.length === 0) {
                    const txt = el.textContent.trim();
                    if (txt.includes('/ malam')) el.textContent = fmt(perNight) + ' / malam';
                    else if (/^Rp\s[\d.,]+$/.test(txt)) el.textContent = fmt(total);
                    else if (txt.includes('Total Estimasi')) el.textContent = 'Total Estimasi (' + nights + ' Malam):';
                }
            });
        });
    };

    // Paksa hitung ulang saat halaman dibuka & setiap kali ganti input
    window.updateRatePreview();
    document.getElementById('custom-room-rate')?.addEventListener('input', window.updateRatePreview);
    document.getElementById('res-checkin-date')?.addEventListener('change', window.updateRatePreview);
    document.getElementById('res-checkout-date')?.addEventListener('change', window.updateRatePreview);
    document.querySelectorAll('#tab-reservation input[name="rate_plan"], #tab-reservation input[name="room_id"]').forEach(el => {
        el.addEventListener('change', function () {
            setTimeout(window.updateRatePreview, 10);
        });
    });
});
</script>
</body>
</html>