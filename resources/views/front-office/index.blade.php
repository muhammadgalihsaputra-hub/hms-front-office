<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Front Office HMS — Lab Perhotelan Politeknik Pajajaran</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23047857'/%3E%3Cpath d='M18 50V18a2 2 0 0 1 2-2h24a2 2 0 0 1 2 2v32M12 50h40M25 24h4v4h-4zm10 0h4v4h-4zm-10 8h4v4h-4zm10 0h4v4h-4zm-7 10h8v8h-8z' fill='none' stroke='%23ffffff' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Mode Minimize Sidebar di Desktop */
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
    </style>
<style>
@keyframes hmsPulseGlow {
    0%, 100% { transform: scale(1); filter: drop-shadow(0 0 8px rgba(234, 179, 8, 0.35)); }
    50% { transform: scale(1.07); filter: drop-shadow(0 0 20px rgba(234, 179, 8, 0.75)); }
}
@keyframes hmsSpinRing {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.hms-logo-pulse {
    animation: hmsPulseGlow 1.5s ease-in-out infinite;
}
.hms-gold-ring {
    border: 3px solid rgba(234, 179, 8, 0.2);
    border-top-color: #eab308;
    border-right-color: #10b981;
    animation: hmsSpinRing 0.9s linear infinite;
}
</style>
</head>
<body class="bg-stone-100 text-slate-800 antialiased">
<div id="hms-global-loader" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/75 backdrop-blur-sm transition-opacity duration-200">
    <div class="bg-white/95 border border-amber-200/80 rounded-3xl px-8 py-6 shadow-2xl flex flex-col items-center space-y-3 max-w-xs mx-4 text-center">
        <div class="relative w-24 h-24 flex items-center justify-center">
            <div class="absolute inset-0 rounded-full hms-gold-ring"></div>
            <img src="/images/logo-hms.png" alt="HMS Logo" class="w-16 h-16 object-contain hms-logo-pulse">
        </div>
        <div>
            <div id="hms-loader-title" class="text-sm font-extrabold text-slate-900 tracking-wide">Memproses Data...</div>
            <div class="text-[11px] font-medium text-amber-700 mt-0.5">Integrity &bull; Character &bull; Brilliance</div>
        </div>
    </div>
</div>

    {{-- Overlay Gelap untuk Mobile saat Sidebar Terbuka --}}
    <div id="mobileOverlay" onclick="handleSidebarToggle()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

    <div class="min-h-screen flex">

        {{-- SIDEBAR NAVIGASI (Base Hijau Sage/Emerald Medium) --}}
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-emerald-800 text-emerald-50 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-all duration-200 ease-in-out shadow-xl lg:shadow-none shrink-0">
            <div>
                {{-- Logo / Identitas Hotel Lab --}}
                <div class="sidebar-header p-5 border-b border-emerald-700/80 flex items-center justify-between">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600/90 border border-emerald-300/40 flex items-center justify-center text-white shadow-inner shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z"/><path d="m9 16 .348-.24c1.465-1.013 3.84-1.013 5.304 0L15 16"/><path d="M8 7h.01"/><path d="M16 7h.01"/><path d="M12 7h.01"/><path d="M12 11h.01"/><path d="M16 11h.01"/><path d="M8 11h.01"/><path d="M10 22v-6.5m4 0V22"/></svg></div>
                        <div class="sidebar-label whitespace-nowrap">
                            <div class="font-bold text-white leading-tight">HMS Front Office</div>
                            <div class="text-[11px] text-emerald-200">Lab Perhotelan Poljan</div>
                        </div>
                    </div>
                    <button onclick="handleSidebarToggle()" class="lg:hidden text-emerald-200 hover:text-white p-1">
                        ✕
                    </button>
                </div>

                {{-- Menu Navigasi Per Fitur --}}
                <nav class="p-3 space-y-1.5 text-sm">
                    <div class="sidebar-section-title px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/80 whitespace-nowrap">
                        Menu Operasional
                    </div>

                    <button onclick="switchTab('dashboard')" data-tab="dashboard" title="Dashboard Utama" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left bg-emerald-700 text-white shadow-sm">
                        <span class="text-base shrink-0">📊</span>
                        <span class="sidebar-label whitespace-nowrap">Dashboard Utama</span>
                    </button>

                    <button onclick="switchTab('room-rack')" data-tab="room-rack" title="Visual Room Rack" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-700/60">
                        <span class="flex items-center gap-3">
                            <span class="text-base shrink-0">🛏️</span>
                            <span class="sidebar-label whitespace-nowrap">Visual Room Rack</span>
                        </span>
                        <span class="sidebar-badge text-xs bg-emerald-900/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $stats['vacant_clean'] }}/{{ $stats['total_rooms'] }}</span>
                    </button>

                    <button onclick="switchTab('reservation')" data-tab="reservation" title="Reservasi & Walk-In" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-700/60">
                        <span class="text-base shrink-0">🛎️</span>
                        <span class="sidebar-label whitespace-nowrap">Reservasi & Walk-In</span>
                    </button>

                    <button onclick="switchTab('inhouse')" data-tab="inhouse" title="In-House & Folio" class="nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-700/60">
                        <span class="flex items-center gap-3">
                            <span class="text-base shrink-0">🧾</span>
                            <span class="sidebar-label whitespace-nowrap">In-House & Folio</span>
                        </span>
                        <span class="sidebar-badge text-xs bg-emerald-900/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $reservations->count() }}</span>
                    </button>

                    <button onclick="switchTab('reports')" data-tab="reports" title="Cash Report & CRM" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-700/60">
                        <span class="text-base shrink-0">💰</span>
                        <span class="sidebar-label whitespace-nowrap">Cash Report & CRM</span>
                    </button>
                </nav>
            </div>

            {{-- Footer Sidebar: Reset Mode Praktikum --}}
            <div class="p-3.5 border-t border-emerald-700/80 space-y-3">
                <div class="sidebar-info-box bg-emerald-900/50 rounded-xl p-3 text-xs text-emerald-200 space-y-1">
                    <div class="font-semibold text-white">Mode Praktikum Aktif</div>
                    <p class="text-[11px] leading-relaxed opacity-90">Gunakan tombol di bawah jika sesi praktikum selesai dan ingin mengulang data dari awal.</p>
                </div>
                <form action="{{ route('fo.sandbox.reset') }}" method="POST" onsubmit="return confirm('Reset semua data praktikum ke kondisi awal?')">
                    @csrf
                    <button type="submit" title="Reset Data Praktikum" class="w-full py-2 px-3 rounded-xl text-xs font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/30 hover:bg-amber-500/30 transition flex items-center justify-center gap-1.5">
                        <span>🔄</span>
                        <span class="reset-btn-text whitespace-nowrap">Reset Data Praktikum</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- Top Bar (Header Halaman + Tombol Toggle Sidebar Desktop & Mobile) --}}
            <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-4 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button onclick="handleSidebarToggle()" title="Minimize / Maximize Sidebar" class="p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 hover:border-emerald-200 transition">
                        ☰
                    </button>
                    <div>
                        <h1 id="pageTitle" class="text-lg md:text-xl font-bold text-slate-900">Dashboard Utama</h1>
                        <p class="text-xs text-slate-500 hidden sm:block">Sistem Informasi Front Office — Prodi Perhotelan</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        {{ now()->format('d M Y') }}
                    </span>
                    <button onclick="switchTab('reservation')" class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs md:text-sm font-semibold shadow-sm transition">
                        + Tamu Baru
                    </button>
                </div>
            </header>

            {{-- Area Isi Halaman --}}
            <main class="p-4 md:p-8 max-w-7xl w-full mx-auto space-y-6">

                {{-- Notifikasi Sukses / Error --}}
                @if(session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium flex items-center justify-between">
                        <span>✅ {{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 font-bold">✕</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <div class="font-semibold mb-1">Periksa kembali input Anda:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- TAB 1: DASHBOARD UTAMA --}}
                <section id="tab-dashboard" class="tab-panel space-y-6">
                    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 md:gap-4">
                        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                            <div class="text-xs font-medium text-slate-500">Total Kamar</div>
                            <div class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_rooms'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">Kapasitas Hotel</div>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-emerald-200 shadow-sm">
                            <div class="text-xs font-medium text-emerald-700">Vacant Clean</div>
                            <div class="text-2xl md:text-3xl font-bold text-emerald-700 mt-1">{{ $stats['vacant_clean'] }}</div>
                            <div class="text-[11px] text-emerald-600/80 mt-1">Siap Jual / Check-In</div>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-rose-200 shadow-sm">
                            <div class="text-xs font-medium text-rose-700">Occupied</div>
                            <div class="text-2xl md:text-3xl font-bold text-rose-700 mt-1">{{ $stats['occupied'] }}</div>
                            <div class="text-[11px] text-rose-600/80 mt-1">Sedang Terisi</div>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-amber-200 shadow-sm">
                            <div class="text-xs font-medium text-amber-700">Vacant Dirty</div>
                            <div class="text-2xl md:text-3xl font-bold text-amber-700 mt-1">{{ $stats['vacant_dirty'] }}</div>
                            <div class="text-[11px] text-amber-600/80 mt-1">Perlu Dibersihkan</div>
                        </div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm col-span-2 lg:col-span-1">
                            <div class="text-xs font-medium text-slate-600">Out of Order</div>
                            <div class="text-2xl md:text-3xl font-bold text-slate-700 mt-1">{{ $stats['out_of_order'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">Perbaikan / Maintenance</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-slate-900">Tamu In-House & Reservasi Aktif</h2>
                                <button onclick="switchTab('inhouse')" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola Semua →</button>
                            </div>
                            <div class="divide-y divide-slate-100">
                                @forelse($reservations->take(5) as $res)
                                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div>
                                            <div class="font-semibold text-sm text-slate-900">
                                                Kamar {{ $res->room->room_number }} — {{ $res->guest->full_name }}
                                            </div>
                                            <div class="text-xs text-slate-500">
                                                {{ $res->booking_code }} • <span class="font-semibold text-emerald-700">{{ $res->rate_plan_label }}</span> • {{ $res->check_in_date }} s/d {{ $res->check_out_date }}
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $res->status === 'checked_in' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $res->status === 'checked_in' ? 'In-House' : 'Reserved' }}
                                            </span>
                                            <span class="text-xs font-semibold {{ $res->balance > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                                Sisa: Rp {{ number_format($res->balance, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-8 text-center text-sm text-slate-400">
                                        Belum ada tamu yang menginap atau reservasi aktif hari ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-emerald-800 text-white p-5 rounded-2xl shadow-sm flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="text-xs uppercase tracking-wider text-emerald-200 font-semibold">Pemasukan Front Office Hari Ini</div>
                                <div class="text-3xl font-bold">Rp {{ number_format($cashSummary['total'], 0, ',', '.') }}</div>
                                <div class="pt-3 space-y-1.5 text-xs text-emerald-100 border-t border-emerald-700">
                                    <div class="flex justify-between"><span>Cash:</span><b>Rp {{ number_format($cashSummary['cash'], 0, ',', '.') }}</b></div>
                                    <div class="flex justify-between"><span>QRIS:</span><b>Rp {{ number_format($cashSummary['qris'], 0, ',', '.') }}</b></div>
                                    <div class="flex justify-between"><span>Transfer:</span><b>Rp {{ number_format($cashSummary['transfer'], 0, ',', '.') }}</b></div>
                                    <div class="flex justify-between"><span>Debit:</span><b>Rp {{ number_format($cashSummary['debit'], 0, ',', '.') }}</b></div>
                                </div>
                            </div>
                            <button onclick="switchTab('reports')" class="w-full py-2.5 rounded-xl bg-white text-emerald-900 font-semibold text-xs hover:bg-emerald-50 transition">
                                Lihat Detail Laporan & CRM
                            </button>
                        </div>
                    </div>
                </section>

                {{-- TAB 2: VISUAL ROOM RACK --}}
                <section id="tab-room-rack" class="tab-panel hidden space-y-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Visual Room Rack</h2>
                                <p class="text-xs text-slate-500">Pantau status kebersihan & keterisian setiap kamar secara real-time.</p>
                            </div>
                            <div class="flex flex-wrap gap-2 text-[11px] font-medium">
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">● Vacant Clean</span>
                                <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800">● Occupied</span>
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">● Vacant Dirty</span>
                                <span class="px-2.5 py-1 rounded-full bg-slate-200 text-slate-700">● Out of Order</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5">
                            @foreach($rooms as $room)
                                @php
                                    $cardStyle = match($room->status) {
                                        'vacant_clean' => 'bg-emerald-50/80 border-emerald-300 text-emerald-950',
                                        'occupied' => 'bg-rose-50/80 border-rose-300 text-rose-950',
                                        'vacant_dirty' => 'bg-amber-50/80 border-amber-300 text-amber-950',
                                        default => 'bg-slate-100 border-slate-300 text-slate-700',
                                    };
                                @endphp
                                <div id="room-card-{{ $room->id }}" class="p-4 rounded-2xl border {{ $cardStyle }} flex flex-col justify-between space-y-3 transition-colors duration-200">
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xl font-bold">{{ $room->room_number }}</span>
                                            <span id="room-badge-{{ $room->id }}" class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-white/80 shadow-xs">
                                                {{ str_replace('_', ' ', $room->status) }}
                                            </span>
                                        </div>
                                        <div class="text-xs font-medium mt-1 opacity-85">{{ $room->roomType->name }}</div>
                                        <div class="text-xs opacity-75">Rp {{ number_format($room->roomType->base_rate, 0, ',', '.') }} / mlm</div>
                                    </div>

                                    @if($room->activeReservation)
                                        <div class="text-xs font-semibold pt-2 border-t border-black/10 truncate">
                                            👤 {{ $room->activeReservation->guest->full_name }}
                                        </div>
                                    @else
                                        <div class="pt-2 border-t border-black/10 flex items-center justify-between gap-1">
                                            <span class="text-[11px] opacity-60">Housekeeping:</span>
                                            <div class="flex gap-1" data-room-actions="{{ $room->id }}">
        <button type="button" onclick="instantRoomStatus({{ $room->id }}, '{{ route('fo.rooms.status', $room) }}', 'vacant_clean')" class="{{ $room->status === 'vacant_clean' ? 'hidden' : '' }} btn-set-clean text-[10px] font-semibold px-2.5 py-1 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 active:scale-95 transition">Set Clean</button>
        <button type="button" onclick="instantRoomStatus({{ $room->id }}, '{{ route('fo.rooms.status', $room) }}', 'out_of_order')" class="{{ $room->status === 'out_of_order' ? 'hidden' : '' }} btn-set-ooo text-[10px] font-semibold px-2.5 py-1 rounded-lg bg-slate-600 text-white hover:bg-slate-700 active:scale-95 transition">OOO</button>
    </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- TAB 3: RESERVASI & WALK-IN --}}
                <section id="tab-reservation" class="tab-panel hidden">
                    <div class="bg-white p-5 md:p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5 max-w-4xl">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Form Reservasi, Walk-In & Check-In</h2>
                            <p class="text-xs text-slate-500">Isi data identitas tamu dan pilih kamar yang berstatus Vacant Clean.</p>
                        </div>

                        <form action="{{ route('fo.reservations.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Tamu *</label>
                                <input type="text" name="full_name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Identitas (KTP / Paspor)</label>
                                <input type="text" name="id_number" placeholder="3273xxxxxxxxxxxx" class="w-full rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon / WhatsApp</label>
                                <input type="text" name="phone" placeholder="0812xxxxxxxx" class="w-full rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                            </div>
                            <div class="md:col-span-2">
    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tipe Pemesanan (Booking Source) *</label>
    <input type="hidden" name="booking_source" id="input-booking-source" value="walk_in">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
        <button type="button" onclick="selectBookingSource('walk_in', this)" class="bs-card text-left p-2.5 rounded-xl border-2 border-emerald-600 bg-emerald-50/70 transition">
            <div class="text-xs font-bold text-emerald-950">Walk-In</div>
            <div class="text-[10px] text-emerald-700">Datang Langsung</div>
        </button>
        <button type="button" onclick="selectBookingSource('individual', this)" class="bs-card text-left p-2.5 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition">
            <div class="text-xs font-bold text-slate-800">Individual</div>
            <div class="text-[10px] text-slate-500">Reservasi Pribadi</div>
        </button>
        <button type="button" onclick="selectBookingSource('group', this)" class="bs-card text-left p-2.5 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition">
            <div class="text-xs font-bold text-slate-800">Group</div>
            <div class="text-[10px] text-slate-500">Rombongan / Instansi</div>
        </button>
        <button type="button" onclick="selectBookingSource('ota', this)" class="bs-card text-left p-2.5 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition">
            <div class="text-xs font-bold text-slate-800">OTA / Agent</div>
            <div class="text-[10px] text-slate-500">Traveloka / Tiket</div>
        </button>
    </div>
</div>
<div class="md:col-span-2">
    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama OTA / Group (Opsional)</label>
    <input type="text" name="ota_or_group_name" placeholder="Contoh: Traveloka / Diklat Pemda" class="w-full rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none">
</div>
<div class="md:col-span-2">
    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Kamar (Vacant Clean) *</label>
    @php $firstRoom = $vacantCleanRooms->first(); @endphp
    <input type="hidden" name="room_id" id="res-room-input" value="{{ $firstRoom?->id }}" data-rate="{{ $firstRoom?->roomType->base_rate ?? 0 }}" required>
    <button type="button" onclick="document.getElementById('room-picker-menu').classList.toggle('hidden')" class="w-full flex items-center justify-between rounded-xl border border-slate-300 bg-white hover:border-emerald-500 px-3.5 py-2.5 text-left transition">
        <div>
            <div id="room-picker-title" class="text-sm font-bold text-slate-900">{{ $firstRoom ? "Kamar {$firstRoom->room_number} - {$firstRoom->roomType->name}" : "Tidak ada kamar Vacant Clean" }}</div>
            <div id="room-picker-sub" class="text-xs text-emerald-700 font-medium">{{ $firstRoom ? "Base Rate: Rp " . number_format($firstRoom->roomType->base_rate, 0, ",", ".") . " / malam" : "Set clean kamar di Visual Room Rack" }}</div>
        </div>
        <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-semibold">Pilih Kamar</span>
    </button>
    <div id="room-picker-menu" class="hidden mt-1.5 max-h-60 overflow-y-auto rounded-2xl border border-emerald-200 bg-white shadow-xl divide-y divide-slate-100">
        @foreach($vacantCleanRooms as $room)
            <button type="button" onclick="pickRoom('{{ $room->id }}', '{{ $room->room_number }}', '{{ $room->roomType->name }}', {{ $room->roomType->base_rate }})" class="w-full flex items-center justify-between px-4 py-2.5 text-left hover:bg-emerald-50 transition">
                <div><span class="font-bold text-sm text-slate-900">Kamar {{ $room->room_number }}</span><span class="text-xs text-slate-600 ml-1.5">&bull; {{ $room->roomType->name }}</span></div>
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg">Rp {{ number_format($room->roomType->base_rate, 0, ",", ".") }}</span>
            </button>
        @endforeach
    </div>
</div>
<div class="md:col-span-2">
    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Room Rate Plan (Meal Plan) *</label>
    <input type="hidden" name="rate_plan" id="res-plan-input" value="RB" data-supp="100000">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
        <button type="button" onclick="selectRatePlan('RB', 100000, this)" class="rp-card text-left p-3 rounded-xl border-2 border-emerald-600 bg-emerald-50/70 transition">
            <div class="flex items-center justify-between"><span class="text-xs font-extrabold text-emerald-900">RB &bull; Breakfast</span><span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-200 text-emerald-900">+100rb</span></div>
            <div class="text-[11px] text-slate-600 mt-1">Kamar + Sarapan Pagi</div>
        </button>
        <button type="button" onclick="selectRatePlan('RO', 0, this)" class="rp-card text-left p-3 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition">
            <div class="flex items-center justify-between"><span class="text-xs font-extrabold text-slate-800">RO &bull; Room Only</span><span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-700">+Rp 0</span></div>
            <div class="text-[11px] text-slate-500 mt-1">Kamar Saja Tanpa Makan</div>
        </button>
        <button type="button" onclick="selectRatePlan('HB', 225000, this)" class="rp-card text-left p-3 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition">
            <div class="flex items-center justify-between"><span class="text-xs font-extrabold text-slate-800">HB &bull; Half Board</span><span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-700">+225rb</span></div>
            <div class="text-[11px] text-slate-500 mt-1">Sarapan + Dinner</div>
        </button>
        <button type="button" onclick="selectRatePlan('FB', 350000, this)" class="rp-card text-left p-3 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition">
            <div class="flex items-center justify-between"><span class="text-xs font-extrabold text-slate-800">FB &bull; Full Board</span><span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-700">+350rb</span></div>
            <div class="text-[11px] text-slate-500 mt-1">Sarapan + Lunch + Dinner</div>
        </button>
    </div>
    <div id="rate-preview-text" class="mt-2 px-3 py-2 rounded-xl bg-emerald-900 text-emerald-50 text-xs font-semibold flex items-center justify-between"></div>
</div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Check-In *</label>
                                <input type="date" name="check_in_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Check-Out *</label>
                                <input type="date" name="check_out_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Khusus / Preferensi Tamu (CRM)</label>
                                <input type="text" name="preferences" placeholder="Contoh: Non-smoking room, extra pillow, alergi kacang" class="w-full rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                            </div>
                            <div class="md:col-span-2 pt-2 flex flex-col sm:flex-row gap-3">
                                <button type="submit" name="action_type" value="reserve" class="px-5 py-2.5 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition">
                                    Simpan Sebagai Reservasi
                                </button>
                                <button type="submit" name="action_type" value="checkin_now" class="px-5 py-2.5 rounded-xl bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800 shadow-sm transition">
                                    Proses Check-In Langsung
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                {{-- TAB 4: IN-HOUSE & GUEST FOLIO --}}
                <section id="tab-inhouse" class="tab-panel hidden space-y-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Tamu In-House, Reservasi & Guest Folio</h2>
                            <p class="text-xs text-slate-500">Kelola transaksi tambahan (F&B/Laundry), pembayaran, pindah kamar, perpanjang menginap, hingga Check-Out.</p>
                        </div>

                        <div class="space-y-4">
                            @forelse($reservations as $res)
                                <div class="p-4 rounded-2xl border border-slate-200 bg-stone-50/60 space-y-4">
                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 pb-3 border-b border-slate-200">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="px-2.5 py-0.5 rounded-lg bg-emerald-700 text-white font-bold text-sm">
                                                    Kamar {{ $res->room->room_number }}
                                                </span>
                                                <span class="font-bold text-base text-slate-900">{{ $res->guest->full_name }}</span>
                                                <span class="font-mono text-xs text-slate-500">({{ $res->booking_code }})</span>
                                            </div>
                                            <div class="text-xs text-slate-600 mt-1">
                                                {{ strtoupper($res->booking_source) }} {{ $res->ota_or_group_name ? '• '.$res->ota_or_group_name : '' }}
                                                • Menginap: <b>{{ $res->check_in_date }}</b> s/d <b>{{ $res->check_out_date }}</b> ({{ $res->nights }} malam)
                                            </div>
                                            @if($res->guest->preferences)
                                                <div class="text-xs text-emerald-800 mt-1">📌 Catatan CRM: {{ $res->guest->preferences }}</div>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $res->status === 'checked_in' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $res->status === 'checked_in' ? 'CHECKED IN' : 'RESERVED' }}
                                            </span>
                                            @if($res->status === 'reserved')
                                                <form action="{{ route('fo.reservations.checkin', $res) }}" method="POST">
                                                    @csrf
                                                    <button class="bg-emerald-700 hover:bg-emerald-800 text-white px-3.5 py-1.5 rounded-xl text-xs font-semibold">Check-In</button>
                                                </form>
                                            @endif
                                            @if($res->status === 'checked_in')
                                                <form action="{{ route('fo.reservations.checkout', $res) }}" method="POST">
                                                    @csrf
                                                    <button class="bg-rose-600 hover:bg-rose-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-semibold">Check-Out</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 text-xs">
                                        <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2">
                                            <div class="font-bold text-slate-700 uppercase">Ringkasan Folio</div>
                                            <div class="flex justify-between"><span>Total Tagihan:</span><b>Rp {{ number_format($res->total_charges, 0, ',', '.') }}</b></div>
                                            <div class="flex justify-between"><span>Sudah Dibayar:</span><b class="text-emerald-700">Rp {{ number_format($res->total_payments, 0, ',', '.') }}</b></div>
                                            <div class="flex justify-between pt-1.5 border-t text-sm font-bold {{ $res->balance > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                                <span>Sisa Tagihan:</span>
                                                <span>Rp {{ number_format($res->balance, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2">
                                            <div class="font-bold text-slate-700 uppercase">Tambah Charge / Pembayaran</div>
                                            <form action="{{ route('fo.reservations.folio.add', $res) }}" method="POST" class="space-y-2">
                                                @csrf
                                                <input type="text" name="description" placeholder="Keterangan (Misal: Room Service / Pelunasan)" required class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs">
                                                <div class="grid grid-cols-3 gap-1.5">
                                                    <select name="type" class="border border-slate-300 rounded-lg px-2 py-1.5 text-xs">
                                                        <option value="charge">+ Charge</option>
                                                        <option value="payment">✓ Bayar</option>
                                                    </select>
                                                    <select name="payment_method" class="border border-slate-300 rounded-lg px-2 py-1.5 text-xs">
                                                        <option value="cash">Cash</option>
                                                        <option value="qris">QRIS</option>
                                                        <option value="transfer">Transfer</option>
                                                        <option value="debit">Debit</option>
                                                    </select>
                                                    <input type="number" name="amount" placeholder="Nominal" required class="border border-slate-300 rounded-lg px-2 py-1.5 text-xs">
                                                </div>
                                                <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white py-1.5 rounded-lg font-semibold">Simpan Transaksi Folio</button>
                                            </form>
                                        </div>

                                        <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2.5">
                                            <div class="font-bold text-slate-700 uppercase">Room Move & Extend Stay</div>
                                            <form action="{{ route('fo.reservations.room-move', $res) }}" method="POST" class="flex gap-1.5">
                                                @csrf
                                                <select name="new_room_id" class="flex-1 border border-slate-300 rounded-lg px-2 py-1.5 text-xs">
                                                    @foreach($vacantCleanRooms as $vRoom)
                                                        <option value="{{ $vRoom->id }}">Pindah ke {{ $vRoom->room_number }}</option>
                                                    @endforeach
                                                </select>
                                                <button class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-3 py-1.5 rounded-lg font-semibold">Move</button>
                                            </form>
                                            <form action="{{ route('fo.reservations.extend-stay', $res) }}" method="POST" class="flex gap-1.5">
                                                @csrf
                                                <input type="date" name="new_check_out_date" min="{{ date('Y-m-d', strtotime($res->check_out_date . ' +1 day')) }}" value="{{ date('Y-m-d', strtotime($res->check_out_date . ' +1 day')) }}" class="flex-1 border border-slate-300 rounded-lg px-2 py-1.5 text-xs">
                                                <button class="bg-emerald-100 hover:bg-emerald-200 text-emerald-900 px-3 py-1.5 rounded-lg font-semibold">Extend</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 text-center text-sm text-slate-400">
                                    Belum ada reservasi atau tamu aktif. Klik tombol <b>+ Tamu Baru</b> di pojok kanan atas untuk memulai.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>

                                {{-- TAB 5: CASH REPORT & CRM TAMU --}}
                <section id="tab-reports" class="tab-panel hidden space-y-6">
                    {{-- Filter Rentang Waktu Ala ShopeePay / SeaBank --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Pemantauan & Laporan Keuangan Front Office</h2>
                                <p class="text-xs text-slate-500">Pilih rentang tanggal untuk memantau arus kas dan riwayat pembayaran tamu.</p>
                            </div>
                            {{-- Tombol Preset Cepat --}}
                            <div class="flex flex-wrap gap-1.5 text-xs">
                                <a href="{{ route('fo.index', ['start_date' => date('Y-m-d'), 'end_date' => date('Y-m-d')]) }}" onclick="localStorage.setItem('hms_active_tab', 'reports')" class="px-3 py-1.5 rounded-full border font-medium transition {{ ($startDate == date('Y-m-d') && $endDate == date('Y-m-d')) ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-stone-50 text-slate-700 border-slate-200 hover:bg-emerald-50' }}">
                                    Hari Ini
                                </a>
                                <a href="{{ route('fo.index', ['start_date' => date('Y-m-d', strtotime('-6 days')), 'end_date' => date('Y-m-d')]) }}" onclick="localStorage.setItem('hms_active_tab', 'reports')" class="px-3 py-1.5 rounded-full border font-medium transition {{ ($startDate == date('Y-m-d', strtotime('-6 days')) && $endDate == date('Y-m-d')) ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-stone-50 text-slate-700 border-slate-200 hover:bg-emerald-50' }}">
                                    7 Hari Terakhir
                                </a>
                                <a href="{{ route('fo.index', ['start_date' => date('Y-m-01'), 'end_date' => date('Y-m-d')]) }}" onclick="localStorage.setItem('hms_active_tab', 'reports')" class="px-3 py-1.5 rounded-full border font-medium transition {{ ($startDate == date('Y-m-01') && $endDate == date('Y-m-d')) ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-stone-50 text-slate-700 border-slate-200 hover:bg-emerald-50' }}">
                                    Bulan Ini
                                </a>
                            </div>
                        </div>

                        {{-- Form Pilih Tanggal Manual --}}
                        <form action="{{ route('fo.index') }}" method="GET" onsubmit="localStorage.setItem('hms_active_tab', 'reports')" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                            </div>
                            <button type="submit" class="w-full py-2 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold transition">
                                🔍 Tampilkan Periode
                            </button>
                        </form>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="font-bold text-slate-900">Ringkasan Kas Periode Terpilih</h3>
                                <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div class="p-3.5 rounded-xl bg-stone-50 border border-slate-200">
                                    <div class="text-slate-500">Tunai (Cash)</div>
                                    <div class="text-base font-bold mt-1">Rp {{ number_format($cashSummary['cash'], 0, ',', '.') }}</div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-stone-50 border border-slate-200">
                                    <div class="text-slate-500">QRIS</div>
                                    <div class="text-base font-bold mt-1">Rp {{ number_format($cashSummary['qris'], 0, ',', '.') }}</div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-stone-50 border border-slate-200">
                                    <div class="text-slate-500">Transfer Bank</div>
                                    <div class="text-base font-bold mt-1">Rp {{ number_format($cashSummary['transfer'], 0, ',', '.') }}</div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-stone-50 border border-slate-200">
                                    <div class="text-slate-500">Kartu Debit / EDC</div>
                                    <div class="text-base font-bold mt-1">Rp {{ number_format($cashSummary['debit'], 0, ',', '.') }}</div>
                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                                <span class="text-sm font-semibold text-emerald-900">Total Pembayaran Masuk</span>
                                <span class="text-lg font-bold text-emerald-800">Rp {{ number_format($cashSummary['total'], 0, ',', '.') }}</span>
                            </div>

                            {{-- Riwayat Mutasi Pembayaran Masuk --}}
                            <div class="pt-2 space-y-2">
                                <div class="text-xs font-bold text-slate-700 uppercase">Mutasi Pembayaran Masuk ({{ $filteredPayments->count() }} Transaksi)</div>
                                <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto text-xs">
                                    @forelse($filteredPayments as $pay)
                                        <div class="py-2.5 flex items-center justify-between gap-2">
                                            <div>
                                                <div class="font-semibold text-slate-900">{{ $pay->description }}</div>
                                                <div class="text-slate-500">
                                                    {{ $pay->created_at->format('d M Y H:i') }} • Kamar {{ $pay->reservation->room->room_number ?? '-' }} ({{ $pay->reservation->guest->full_name ?? '-' }})
                                                </div>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <div class="font-bold text-emerald-700">+ Rp {{ number_format($pay->amount, 0, ',', '.') }}</div>
                                                <span class="uppercase text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">{{ $pay->payment_method }}</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-6 text-center text-slate-400">Tidak ada pembayaran masuk pada rentang tanggal ini.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <h3 class="font-bold text-slate-900">Database Profil Tamu (CRM)</h3>
                            <div class="divide-y divide-slate-100 text-xs max-h-[32rem] overflow-y-auto">
                                @forelse($guests as $guest)
                                    <div class="py-3 flex items-center justify-between gap-2">
                                        <div>
                                            <div class="font-bold text-sm text-slate-900">{{ $guest->full_name }}</div>
                                            <div class="text-slate-500">{{ $guest->phone ?? 'No. HP -' }} • ID: {{ $guest->id_number ?? '-' }}</div>
                                            @if($guest->preferences)
                                                <div class="text-emerald-700 mt-0.5">Preferensi: {{ $guest->preferences }}</div>
                                            @endif
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold shrink-0">
                                            {{ $guest->reservations_count }}x Menginap
                                        </span>
                                    </div>
                                @empty
                                    <div class="py-8 text-center text-slate-400">Belum ada data tamu tersimpan.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>

    {{-- Script Navigasi Tab & Minimize/Maximize Sidebar --}}
    <script>
        const tabTitles = {
            'dashboard': 'Dashboard Utama',
            'room-rack': 'Visual Room Rack',
            'reservation': 'Reservasi & Walk-In',
            'inhouse': 'In-House & Guest Folio',
            'reports': 'Cash Report & CRM Tamu'
        };

        function switchTab(tabName) {
            document.querySelectorAll('.tab-panel').forEach(el => el.classList.add('hidden'));
            const activePanel = document.getElementById('tab-' + tabName);
            if (activePanel) activePanel.classList.remove('hidden');

            document.querySelectorAll('.nav-btn').forEach(btn => {
                if (btn.dataset.tab === tabName) {
                    btn.classList.add('bg-emerald-700', 'text-white', 'shadow-sm');
                    btn.classList.remove('text-emerald-100', 'hover:bg-emerald-700/60');
                } else {
                    btn.classList.remove('bg-emerald-700', 'text-white', 'shadow-sm');
                    btn.classList.add('text-emerald-100', 'hover:bg-emerald-700/60');
                }
            });

            document.getElementById('pageTitle').innerText = tabTitles[tabName] || 'Front Office';
            localStorage.setItem('hms_active_tab', tabName);

            // Tutup drawer otomatis jika di layar mobile
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    document.getElementById('mobileOverlay').classList.add('hidden');
                }
            }
        }

        function handleSidebarToggle() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');

            if (window.innerWidth >= 1024) {
                // Desktop: Minimize / Maximize (ikon saja vs full teks)
                sidebar.classList.toggle('is-minimized');
                localStorage.setItem('hms_sidebar_minimized', sidebar.classList.contains('is-minimized') ? '1' : '0');
            } else {
                // Mobile: Buka / Tutup Drawer
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Pulihkan tab aktif terakhir
            const savedTab = localStorage.getItem('hms_active_tab');
            if (savedTab && document.getElementById('tab-' + savedTab)) {
                switchTab(savedTab);
            }
            // Pulihkan status minimize sidebar di desktop
            if (window.innerWidth >= 1024 && localStorage.getItem('hms_sidebar_minimized') === '1') {
                document.getElementById('sidebar').classList.add('is-minimized');
            }
        });
            function updateRatePreview() {
            const roomSel = document.getElementById('res-room-select');
            const planSel = document.getElementById('res-plan-select');
            const out = document.getElementById('rate-preview-text');
            if (!roomSel || !planSel || !out || roomSel.selectedIndex < 0) return;
            const baseRate = parseFloat(roomSel.options[roomSel.selectedIndex].dataset.rate || 0);
            const supp = parseFloat(planSel.options[planSel.selectedIndex].dataset.supp || 0);
            const total = baseRate + supp;
            out.textContent = 'Total Rate: Rp ' + total.toLocaleString('id-ID') + ' / malam (incl. meal plan)';
        }
        document.addEventListener('DOMContentLoaded', updateRatePreview);
    function selectBookingSource(val, btn) {
    document.getElementById("input-booking-source").value = val;
    document.querySelectorAll(".bs-card").forEach(el => {
        el.className = "bs-card text-left p-2.5 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition";
    });
    btn.className = "bs-card text-left p-2.5 rounded-xl border-2 border-emerald-600 bg-emerald-50/70 transition";
}
function pickRoom(id, num, type, rate) {
    const i = document.getElementById("res-room-input");
    i.value = id;
    i.dataset.rate = rate;
    document.getElementById("room-picker-title").textContent = "Kamar " + num + " - " + type;
    document.getElementById("room-picker-sub").textContent = "Base Rate: Rp " + Number(rate).toLocaleString("id-ID") + " / malam";
    document.getElementById("room-picker-menu").classList.add("hidden");
    updateRatePreview();
}
function selectRatePlan(code, supp, btn) {
    const i = document.getElementById("res-plan-input");
    i.value = code;
    i.dataset.supp = supp;
    document.querySelectorAll(".rp-card").forEach(el => {
        el.className = "rp-card text-left p-3 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition";
    });
    btn.className = "rp-card text-left p-3 rounded-xl border-2 border-emerald-600 bg-emerald-50/70 transition";
    updateRatePreview();
}
function updateRatePreview() {
    const r = document.getElementById("res-room-input"), p = document.getElementById("res-plan-input"), o = document.getElementById("rate-preview-text");
    if (!r || !p || !o) return;
    const t = parseFloat(r.dataset.rate || 0) + parseFloat(p.dataset.supp || 0);
    o.innerHTML = "<span>Estimasi Tarif Kamar (" + p.value + "):</span><span>Rp " + t.toLocaleString("id-ID") + " / malam</span>";
}
async function instantRoomStatus(id, url, st) {
    const c = document.getElementById("room-card-" + id), b = document.getElementById("room-badge-" + id), a = document.querySelector("[data-room-actions=\"" + id + "\"]");
    if (c && b) {
        if (st === "vacant_clean") {
            c.className = "p-4 rounded-2xl border bg-emerald-50/80 border-emerald-300 text-emerald-950 flex flex-col justify-between space-y-3 transition-colors duration-200";
            b.textContent = "VACANT CLEAN";
            a?.querySelector(".btn-set-clean")?.classList.add("hidden");
            a?.querySelector(".btn-set-ooo")?.classList.remove("hidden");
        } else {
            c.className = "p-4 rounded-2xl border bg-slate-100 border-slate-300 text-slate-700 flex flex-col justify-between space-y-3 transition-colors duration-200";
            b.textContent = "OUT OF ORDER";
            a?.querySelector(".btn-set-ooo")?.classList.add("hidden");
            a?.querySelector(".btn-set-clean")?.classList.remove("hidden");
        }
    }
    await fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ _method: "PATCH", status: st })
    });
}
document.addEventListener("DOMContentLoaded", updateRatePreview);
function selectBookingSource(val, btn) {
    document.getElementById("input-booking-source").value = val;
    document.querySelectorAll(".bs-card").forEach(el => {
        el.className = "bs-card text-left p-2.5 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition";
    });
    btn.className = "bs-card text-left p-2.5 rounded-xl border-2 border-emerald-600 bg-emerald-50/70 transition";
}
function pickRoom(id, num, type, rate) {
    const i = document.getElementById("res-room-input");
    i.value = id;
    i.dataset.rate = rate;
    document.getElementById("room-picker-title").textContent = "Kamar " + num + " - " + type;
    document.getElementById("room-picker-sub").textContent = "Base Rate: Rp " + Number(rate).toLocaleString("id-ID") + " / malam";
    document.getElementById("room-picker-menu").classList.add("hidden");
    updateRatePreview();
}
function selectRatePlan(code, supp, btn) {
    const i = document.getElementById("res-plan-input");
    i.value = code;
    i.dataset.supp = supp;
    document.querySelectorAll(".rp-card").forEach(el => {
        el.className = "rp-card text-left p-3 rounded-xl border border-slate-200 bg-white hover:border-emerald-400 transition";
    });
    btn.className = "rp-card text-left p-3 rounded-xl border-2 border-emerald-600 bg-emerald-50/70 transition";
    updateRatePreview();
}
function updateRatePreview() {
    const r = document.getElementById("res-room-input"), p = document.getElementById("res-plan-input"), o = document.getElementById("rate-preview-text");
    if (!r || !p || !o) return;
    const t = parseFloat(r.dataset.rate || 0) + parseFloat(p.dataset.supp || 0);
    o.innerHTML = "<span>Estimasi Tarif Kamar (" + p.value + "):</span><span>Rp " + t.toLocaleString("id-ID") + " / malam</span>";
}
async function instantRoomStatus(id, url, st) {
    const c = document.getElementById("room-card-" + id), b = document.getElementById("room-badge-" + id), a = document.querySelector("[data-room-actions=\"" + id + "\"]");
    if (c && b) {
        if (st === "vacant_clean") {
            c.className = "p-4 rounded-2xl border bg-emerald-50/80 border-emerald-300 text-emerald-950 flex flex-col justify-between space-y-3 transition-colors duration-200";
            b.textContent = "VACANT CLEAN";
            a?.querySelector(".btn-set-clean")?.classList.add("hidden");
            a?.querySelector(".btn-set-ooo")?.classList.remove("hidden");
        } else {
            c.className = "p-4 rounded-2xl border bg-slate-100 border-slate-300 text-slate-700 flex flex-col justify-between space-y-3 transition-colors duration-200";
            b.textContent = "OUT OF ORDER";
            a?.querySelector(".btn-set-ooo")?.classList.add("hidden");
            a?.querySelector(".btn-set-clean")?.classList.remove("hidden");
        }
    }
    await fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ _method: "PATCH", status: st })
    });
}
document.addEventListener("DOMContentLoaded", updateRatePreview);
function pickFolioType(btn, val) {
    const wrap = btn.parentElement;
    wrap.querySelector('.folio-type-val').value = val;
    wrap.querySelectorAll('.ft-btn').forEach(b => {
        b.className = "ft-btn py-1.5 px-2.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-600 hover:border-emerald-400 transition";
    });
    btn.className = "ft-btn py-1.5 px-2.5 rounded-lg text-xs font-bold border-2 border-emerald-600 bg-emerald-50 text-emerald-900 transition";
}
function pickFolioPm(btn, val) {
    const wrap = btn.parentElement;
    wrap.querySelector('.folio-pm-val').value = val;
    wrap.querySelectorAll('.fpm-btn').forEach(b => {
        b.className = "fpm-btn py-1 px-1.5 rounded-lg text-[11px] font-semibold border border-slate-200 bg-white text-slate-600 hover:border-emerald-400 transition";
    });
    btn.className = "fpm-btn py-1 px-1.5 rounded-lg text-[11px] font-bold border-2 border-emerald-600 bg-emerald-50 text-emerald-900 transition";
}
function pickMoveRoom(btn, id, num) {
    const box = btn.closest('.relative');
    box.querySelector('.move-room-val').value = id;
    box.querySelector('.move-room-label').textContent = 'Pindah ke ' + num;
    btn.parentElement.classList.add('hidden');
}
function toggleHmsLoader(show, title = 'Memproses Data...') {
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
    t.innerHTML = '<img src="/images/logo-hms.png" class="w-6 h-6 object-contain bg-white rounded-full p-0.5 shrink-0"><span>' + msg + '</span>';
    t.style.opacity = '1';
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => { t.style.opacity = '0'; }, 3200);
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
    if (newMain && curMain) {
        curMain.innerHTML = newMain.innerHTML;
    }

    const newAside = doc.querySelector('aside');
    const curAside = document.querySelector('aside');
    if (newAside && curAside) {
        curAside.innerHTML = newAside.innerHTML;
    }

    if (typeof switchTab === 'function') switchTab(targetTab);
    if (typeof updateRatePreview === 'function') updateRatePreview();
}

document.addEventListener('submit', async function(e) {
    const form = e.target;
    if (!form || form.method.toUpperCase() !== 'POST') return;
    e.preventDefault();

    const submitter = e.submitter || form.querySelector('button[type="submit"], button:not([type])');
    const origText = submitter ? submitter.innerHTML : '';
    if (submitter) {
        submitter.disabled = true;
    }

    const activePanel = document.querySelector('.tab-panel:not(.hidden)');
    let targetTab = activePanel ? activePanel.id.replace('tab-', '') : 'dashboard';
    let loaderText = 'Menyimpan Data...';

    if (submitter && submitter.value === 'checkin_now') {
        targetTab = 'in-house';
        loaderText = 'Memproses Check-In Tamu...';
    } else if (submitter && submitter.value === 'reserve') {
        targetTab = 'dashboard';
        loaderText = 'Menyimpan Reservasi...';
    } else if (form.action.includes('/checkin')) {
        targetTab = 'in-house';
        loaderText = 'Memproses Check-In...';
    } else if (form.action.includes('/checkout')) {
        targetTab = 'room-rack';
        loaderText = 'Menyelesaikan Check-Out...';
    } else if (form.action.includes('/folio')) {
        loaderText = 'Mencatat Transaksi Folio...';
    } else if (form.action.includes('/room-move')) {
        loaderText = 'Memindahkan Kamar...';
    }

    toggleHmsLoader(true, loaderText);

    try {
        const fd = new FormData(form);
        if (submitter && submitter.name) {
            fd.append(submitter.name, submitter.value);
        }
        const res = await fetch(form.action, {
            method: 'POST',
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) {
            toggleHmsLoader(false);
            showInstantToast('Gagal menyimpan data. Periksa kembali input Anda.', true);
            if (submitter) { submitter.disabled = false; submitter.innerHTML = origText; }
            return;
        }
        await refreshAppView(targetTab);
        toggleHmsLoader(false);
        showInstantToast('Data tersimpan & tampilan diperbarui otomatis!');
    } catch (err) {
        toggleHmsLoader(false);
        showInstantToast('Terjadi gangguan koneksi.', true);
        if (submitter) { submitter.disabled = false; submitter.innerHTML = origText; }
    }
});
</script>
</body>
</html>