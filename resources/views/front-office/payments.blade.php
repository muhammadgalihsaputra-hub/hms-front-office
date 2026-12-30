<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran, Multiple Settlement & Indikator Charge — PMS — Room Division Prodi Perhotelan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
<style>
    .sidebar-mini { width: 5.25rem !important; }
    .sidebar-mini .sidebar-label,
    .sidebar-mini .sidebar-badge,
    .sidebar-mini .sidebar-chevron,
    .sidebar-mini .sidebar-info-box,
    .sidebar-mini .reset-btn-text { display: none !important; }
    .sidebar-mini .sidebar-mini-icon { display: inline-block !important; }
    .sidebar-mini .nav-btn { justify-content: center; padding-left: 0.5rem; padding-right: 0.5rem; }
</style>
<script>
function _legacy_handleSidebarToggle() {
    const sb = document.getElementById('app-sidebar');
    const ov = document.getElementById('sidebar-backdrop');
    if (!sb) return;
    sb.classList.toggle('-translate-x-full');
    if (ov) ov.classList.toggle('hidden');
}
function _legacy_toggleDesktopSidebarMini() {
    const sb = document.getElementById('app-sidebar');
    const ic = document.getElementById('sidebar-collapse-icon');
    if (!sb) return;
    sb.classList.toggle('sidebar-mini');
    if (ic) ic.classList.toggle('rotate-180');
}
function _legacy_toggleSidebarGroup(groupName, btn) {
    const grp = btn.closest('.sidebar-group');
    if (!grp) return;
    const items = grp.querySelector('.sidebar-group-items');
    const chev = grp.querySelector('.sidebar-chevron');
    if (items) items.classList.toggle('hidden');
    if (chev) chev.classList.toggle('rotate-180');
}
function smoothGoBack(fallbackUrl) {
    if (document.referrer && document.referrer.indexOf(window.location.host) !== -1 && window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = fallbackUrl;
    }
}
</script>
</head>
<body class="bg-stone-100 text-slate-800 antialiased min-h-screen">
<!-- UNIFIED_SHELL_START -->
<div id="sidebar-backdrop" onclick="window.handleSidebarToggle()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>
<div class="min-h-screen flex"><aside id="app-sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-72 bg-emerald-900 text-white flex flex-col justify-between transition-all duration-200 -translate-x-full lg:translate-x-0 overflow-y-auto shrink-0 shadow-xl"><div><div class="p-4 border-b border-emerald-800 flex items-center justify-between gap-2"><a href="{{ route('fo.index') }}#dashboard" class="flex items-center gap-3 overflow-hidden"><div class="w-10 h-10 rounded-xl bg-white/95 p-1 flex items-center justify-center shrink-0 shadow-xs"><img src="{{ asset('images/logo-hms.png') }}" alt="Logo Poljan" class="w-full h-full object-contain">
                    </div>
                    <div class="sidebar-label whitespace-nowrap"><div class="font-extrabold text-white leading-tight">PMS</div>
                        <div class="text-[11px] text-amber-300 font-medium">Lab Perhotelan Terpadu</div>
                    </div>
                </a>
                <button type="button" onclick="window.handleSidebarToggle()" class="lg:hidden text-emerald-200 hover:text-white p-1">✕</button>
            </div>

            <div class="px-3 pt-2.5 pb-1 flex items-center justify-between"><span class="sidebar-label text-[10px] font-bold uppercase tracking-widest text-emerald-300/60">Integrated Navigation</span>
                <button type="button" onclick="window.toggleDesktopSidebarMini()" title="Perkecil / Perlebar Sidebar" class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-950/60 text-emerald-200 hover:bg-emerald-700 hover:text-white transition mx-auto lg:mx-0"><svg id="sidebar-collapse-icon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </button>
            </div>

            <nav class="p-3 pt-1 space-y-2 text-sm">
                                {{-- 1. BERANDA (STANDALONE) --}}
                <div class="space-y-1">
                    <a href="{{ route('fo.index') }}#dashboard" title="Dashboard" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Dashboard</span></a>
                </div>

                {{-- 2. Front Office --}}
                <div class="sidebar-group pt-1.5 border-t border-emerald-800/70" data-group="modul-fo"><button type="button" onclick="toggleSidebarGroup('modul-fo', this)" title="Front Office" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-wider text-emerald-200 bg-emerald-950/40 border border-emerald-800/80 hover:bg-emerald-800/70 transition"><span class="sidebar-label truncate">Front Office</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto"></span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items mt-1.5 space-y-1 {{ in_array(auth()->user()->role, ['admin', 'master']) ? '' : 'hidden' }}"><a href="{{ route('fo.index') }}#room-rack" title="Room Available" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Room Available</span></a>
                        <a href="{{ route('fo.index') }}#reservation" title="Reservation" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Reservation</span></a>
                        <a href="{{ route('fo.index') }}#inhouse" title="In-House" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">In-House</span></a>
                    </div>
                </div>

                {{-- 3. KASIR & SETTLEMENT --}}
                <div class="sidebar-group pt-1.5 border-t border-emerald-800/70" data-group="kasir-settlement"><button type="button" onclick="toggleSidebarGroup('kasir-settlement', this)" title="FO Cashier" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-wider text-amber-300 bg-emerald-950/70 border border-emerald-700/70 hover:bg-emerald-950 transition"><span class="sidebar-label truncate">FO Cashier</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto"></span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items mt-1.5 space-y-1"><a href="{{ route('fo.payments.index') }}" title="FO Cashier & DSR" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition text-left bg-emerald-700 text-white shadow-sm"><span class="sidebar-label flex-1 truncate">FO Cashier & DSR</span>
                        </a>
                        @if(in_array(auth()->user()->role, ['admin', 'master']))
                            
                        @endif
                        <a href="{{ route('fo.dsr.index') }}" title="Daily Sales Report (DSR)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Daily Sales Report (DSR)</span></a>
                        <a href="{{ route('fo.index') }}#reports" title="Cash Report & CRM" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Cash Report & CRM</span></a>
                    </div>
                </div>

                {{-- 4. HOUSEKEEPING --}}
                <div class="sidebar-group pt-1.5 border-t border-emerald-800/70" data-group="modul-hk"><button type="button" onclick="toggleSidebarGroup('modul-hk', this)" title="Housekeeping" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-wider text-emerald-200 bg-emerald-950/40 border border-emerald-800/80 hover:bg-emerald-800/70 transition"><span class="sidebar-label truncate">Housekeeping</span>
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
                <div class="text-[11px] text-amber-300 font-semibold">{{ auth()->user()->roleLabel() }}</div>
            </div>

            <form action="{{ route('logout', [], false) }}" method="POST" data-no-ajax="true">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold bg-rose-500/20 text-rose-200 border border-rose-400/30 hover:bg-rose-500/30 transition flex items-center justify-center gap-1.5"><span></span>
                    <span class="reset-btn-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>
<div class="flex-1 flex flex-col min-w-0 pb-16 lg:pb-0"><header class="bg-white border-b border-slate-200 px-4 md:px-8 py-3.5 flex items-center justify-between sticky top-0 z-20 shadow-2xs">
        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0"><button type="button" onclick="window.handleSidebarToggle()" class="p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-emerald-50 transition shrink-0" title="Menu Navigasi">☰</button>
            <button type="button" onclick="smoothGoBack('{{ route('fo.index') }}#inhouse')" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200 hover:border-emerald-300 text-xs font-bold transition shrink-0"><span>←</span>
                <span>Back</span>
            </button>
            <div class="min-w-0"><h1 class="text-sm sm:text-base md:text-lg font-extrabold text-slate-900 truncate">Pembayaran & Multiple Settlement</h1>
                <p class="text-[11px] text-slate-500 hidden sm:block truncate">FO Cashier • Pelunasan Folio Tamu & Split Payment</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">@if(session('app_mode', 'professional') === 'practice')
                    
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-900 text-amber-300 border border-slate-700" title="Data utama terlindungi dari penghapusan dummy">Mode Profesional
                    </span>
                @endif
            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})
            </span>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">{{ now()->format('d M Y') }}
            </span>
        </div>
    </header>
    <div class="flex-1"><main class="max-w-7xl mx-auto p-4 md:p-8 space-y-6">

        @if(session('success'))
            <div data-hms-flash="1" class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-bold">✓ {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div data-hms-flash="1" class="p-3.5 rounded-2xl bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold">{{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">{{-- KOLOM KIRI (4 KOLOM): PILIH TAMU & STATUS PELUNASAN --}}
            <div class="lg:col-span-4 space-y-3"><div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs space-y-3"><div><h2 class="text-sm font-extrabold text-slate-900">Pilih Tamu Active ({{ $activeReservations->count() }})</h2>
                        <p class="text-[11px] text-slate-500">Klik tamu untuk melihat rincian charge & riwayat cicilan pembayaran</p>
                    </div>

                    <div class="space-y-2 max-h-[540px] overflow-y-auto pr-1">@forelse($activeReservations as $r)
                            @php
                                $bal = max(0, (float) $r->balance);
                                $isSelected = $selectedReservation && $selectedReservation->id === $r->id;
                            @endphp
                            <a href="{{ route('fo.payments.index', ['reservation_id' => $r->id]) }}" class="block p-3.5 rounded-2xl border transition {{ $isSelected ? 'border-2 border-emerald-600 bg-emerald-50/70 shadow-xs' : 'border-slate-200 bg-white hover:border-emerald-400' }}">
                                <div class="flex items-center justify-between"><span class="px-2 py-0.5 rounded-lg bg-slate-900 text-white text-[11px] font-extrabold">Room {{ $r->room->room_number }}</span>
                                    @if($bal > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">BELUM LUNAS</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">✓ LUNAS</span>
                                    @endif
                                </div>
                                <div class="text-sm font-extrabold text-slate-900 mt-1.5">{{ $r->guest->full_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $r->booking_code }} &bull; {{ strtoupper($r->status) }}</div>
                                <div class="mt-2 pt-2 border-t border-slate-200/70 flex items-center justify-between text-xs"><span class="text-slate-500 font-semibold">Balance Due:</span>
                                    <span class="font-extrabold {{ $bal > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                        Rp {{ number_format($bal, 0, ',', '.') }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="p-6 rounded-xl bg-slate-50 text-center text-xs text-slate-400">No reserved or in-house guests yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (8 KOLOM): DETAIL FOLIO, MULTIPLE PAYMENT, INDIKATOR CHARGE & VALIDASI CHECK-OUT --}}
            <div class="lg:col-span-8 space-y-5">@if($selectedReservation)
                    @php
                        $totalCharge = (float) $selectedReservation->folioItems->where('type', 'charge')->sum('amount');
                        $totalPaid = (float) $selectedReservation->folioItems->where('type', 'payment')->sum('amount');
                        $sisaTagihan = max(0, $totalCharge - $totalPaid);
                        $persenLunas = $totalCharge > 0 ? min(100, round(($totalPaid / $totalCharge) * 100)) : 100;
                        $paymentCount = $selectedReservation->folioItems->where('type', 'payment')->count();
                    @endphp

                    {{-- Kartu Ringkasan Tagihan & Progres Pelunasan --}}
                    <div class="bg-slate-900 text-white p-5 rounded-2xl shadow-sm space-y-4"><div class="flex flex-wrap items-start justify-between gap-3"><div><div class="flex items-center gap-2"><span class="px-2.5 py-0.5 rounded-lg bg-emerald-600 text-xs font-extrabold">Room {{ $selectedReservation->room->room_number }}</span>
                                    <h2 class="text-base font-extrabold">{{ $selectedReservation->guest->full_name }}</h2>
                                    <span class="text-xs text-amber-300 font-bold">({{ $selectedReservation->booking_code }})</span>
                                </div>
                                <p class="text-xs text-slate-300 mt-1">
                                    {{ $selectedReservation->room->roomType->name }} &bull; Paket {{ $selectedReservation->rate_plan }} &bull;
                                    {{ \Carbon\Carbon::parse($selectedReservation->check_in_date)->format('d M Y') }} to {{ \Carbon\Carbon::parse($selectedReservation->check_out_date)->format('d M Y') }}
                                </p>
                            </div>

                            {{-- Tombol Check-Out Terkunci Otomatis Jika Belum Lunas --}}
                            <div>@if($selectedReservation->status === 'reserved')
                                    <form action="{{ route('fo.reservations.checkin', $selectedReservation, false) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold">Process Check-In Tamu
                                        </button>
                                    </form>
                                @elseif($sisaTagihan > 0)
                                    <button type="button" disabled title="Settle the full remaining balance first to unlock the Check-Out button" class="px-4 py-2.5 rounded-xl bg-slate-800 border border-rose-500/40 text-rose-300 text-xs font-extrabold cursor-not-allowed opacity-85">Check-Out Locked (Balance Rp {{ number_format($sisaTagihan, 0, ',', '.') }})
                                    </button>
                                @else
                                    <form action="{{ route('fo.reservations.checkout', $selectedReservation, false) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-extrabold shadow-md">Proses Check-Out (Sudah Lunas)
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- 3 Angka Kunci Settlement --}}
                        <div class="grid grid-cols-3 gap-3 pt-2 border-t border-slate-800"><div class="p-3 rounded-xl bg-slate-800/80"><div class="text-[10px] uppercase text-slate-400 font-bold">Total Charge (Room + Tambahan)</div>
                                <div class="text-sm md:text-base font-extrabold text-white mt-0.5">Rp {{ number_format($totalCharge, 0, ',', '.') }}</div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-800/80"><div class="text-[10px] uppercase text-emerald-300 font-bold">Sudah Dibayar ({{ $paymentCount }}x Termin)</div>
                                <div class="text-sm md:text-base font-extrabold text-emerald-400 mt-0.5">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
                            </div>
                            <div class="p-3 rounded-xl {{ $sisaTagihan > 0 ? 'bg-rose-950/80 border border-rose-500/40' : 'bg-emerald-950/80 border border-emerald-500/40' }}">
                                <div class="text-[10px] uppercase {{ $sisaTagihan > 0 ? 'text-rose-300' : 'text-emerald-300' }} font-bold">Sisa Wajib Dilunasi</div>
                                <div class="text-sm md:text-base font-extrabold {{ $sisaTagihan > 0 ? 'text-amber-300' : 'text-emerald-400' }} mt-0.5">
                                    {{ $sisaTagihan > 0 ? 'Rp ' . number_format($sisaTagihan, 0, ',', '.') : 'LUNAS (Rp 0)' }}
                                </div>
                            </div>
                        </div>

                        {{-- Progress Bar Pelunasan --}}
                        <div class="space-y-1"><div class="flex justify-between text-[11px] font-bold"><span class="text-slate-300">Progres Pelunasan Tagihan</span>
                                <span class="text-amber-300">{{ $persenLunas }}%</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-800 overflow-hidden"><div class="h-full bg-emerald-500 transition-all duration-300" style="width: {{ $persenLunas }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Input Multiple Payment ATAU Tambah Indikator Charge --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-4"><form action="{{ route('fo.reservations.folio.add', $selectedReservation, false) }}" method="POST" class="space-y-3.5" data-balance="{{ $sisaTagihan }}">
                            @csrf
                            <div class="grid grid-cols-2 gap-2"><input type="hidden" name="type" value="payment" id="pay-type-input">
                                <button type="button" onclick="switchPayMode(this, 'payment')" class="pay-mode-btn py-2.5 px-3 rounded-xl text-xs font-extrabold border-2 border-emerald-600 bg-emerald-50 text-emerald-950">Input Pembayaran (Termin / Lunas)
                                </button>
                                <button type="button" onclick="switchPayMode(this, 'charge')" class="pay-mode-btn py-2.5 px-3 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-600">Tambah Indikator Charge Tamu
                                </button>
                            </div>

                            {{-- Pilihan Indikator Charge (Muncul saat mode Tambah Charge) --}}
                            <div id="charge-indicator-picker" class="hidden space-y-2 p-3.5 rounded-xl bg-amber-50/80 border border-amber-200"><label class="block text-xs font-extrabold text-amber-950">Input Manual Indikator Charge (FO):</label>
                                <select onchange="applyChargeIndicator(this)" class="w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-xs font-bold text-slate-800">
                                    <option value="">-- Ketik manual nama & nominal charge di bawah --</option>
                                    @foreach($chargeIndicators as $ci)
                                        <option value="{{ $ci->default_amount }}" data-name="{{ $ci->name }} ({{ $ci->category }})">
                                            [{{ $ci->category }}] {{ $ci->name }} — Rp {{ number_format($ci->default_amount, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tombol Langsung Metode Pembayaran (Muncul saat mode Pembayaran) --}}
                            <div id="payment-method-picker" class="grid grid-cols-4 gap-2"><input type="hidden" name="payment_method" value="cash" id="pay-pm-input">
                                <button type="button" onclick="pickPayMethod(this, 'cash')" class="pm-direct-btn py-2.5 px-2 rounded-xl text-xs font-extrabold border-2 border-emerald-600 bg-emerald-600 text-white shadow-xs">💵 Cash</button>
                                <button type="button" onclick="pickPayMethod(this, 'qris')" class="pm-direct-btn py-2.5 px-2 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700">📱 QRIS</button>
                                <button type="button" onclick="pickPayMethod(this, 'transfer')" class="pm-direct-btn py-2.5 px-2 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700">🏦 Transfer</button>
                                <button type="button" onclick="pickPayMethod(this, 'debit')" class="pm-direct-btn py-2.5 px-2 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700">Debit</button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Transaksi *</label>
                                    <input type="text" id="pay-desc-input" name="description" value="Pembayaran Termin {{ $paymentCount + 1 }}" required placeholder="Keterangan pembayaran atau charge" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                                </div>
                                <div><label class="block text-xs font-bold text-slate-700 mb-1">Nominal (Rp) *</label>
                                    <div class="flex gap-1.5"><div class="relative flex-1"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-extrabold text-slate-400">Rp</span>
                                            <input type="hidden" name="amount" id="pay-amount-raw">
                                            <input type="text" id="pay-amount-display" inputmode="numeric" placeholder="Masukkan nominal" oninput="onPayAmountInput(this, {{ $sisaTagihan }})" required class="w-full border border-slate-300 rounded-xl pl-8 pr-3 py-2 text-sm font-extrabold text-slate-900">
                                        </div>
                                        @if($sisaTagihan > 0)
                                            <button type="button" onclick="setPayExact({{ $sisaTagihan }})" class="px-3 py-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-950 text-xs font-extrabold shrink-0">Lunasi Semua
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Kotak Kalkulator Kembalian / Sisa Tagihan --}}
                            <div id="pay-change-box" class="p-3 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold flex items-center justify-between text-slate-700"><span>Current Balance Due:</span>
                                <span>Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</span>
                            </div>

                            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs shadow-sm transition">Simpan Transaksi ke Folio Tamu
                            </button>
                        </form>
                    </div>

                    {{-- Tabel Riwayat Charge & Multiple Payment Tamu Ini --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3"><h3 class="text-sm font-extrabold text-slate-900">📑 Riwayat Rincian Charge & Pembayaran Bertahap</h3>
                        <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                                    <tr>
                                        <th class="p-2.5">Waktu</th>
                                        <th class="p-2.5">Jenis</th>
                                        <th class="p-2.5">Keterangan</th>
                                        <th class="p-2.5">Metode</th>
                                        <th class="p-2.5 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($selectedReservation->folioItems as $item)
                                        <tr>
                                            <td class="p-2.5 text-slate-500">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="p-2.5">
                                                @if($item->type === 'payment')
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">PEMBAYARAN</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">CHARGE</span>
                                                @endif
                                            </td>
                                            <td class="p-2.5 font-semibold text-slate-800">{{ $item->description }}</td>
                                            <td class="p-2.5 uppercase font-bold text-slate-600">{{ $item->payment_method ?? '-' }}</td>
                                            <td class="p-2.5 text-right font-extrabold {{ $item->type === 'payment' ? 'text-emerald-700' : 'text-rose-600' }}">
                                                {{ $item->type === 'payment' ? '-' : '+' }} Rp {{ number_format($item->amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script>
    function fmtTitik(n) {
        if (!n && n !== 0) return '';
        return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function switchPayMode(btn, mode) {
        document.getElementById('pay-type-input').value = mode;
        document.querySelectorAll('.pay-mode-btn').forEach(b => {
            b.className = 'pay-mode-btn py-2.5 px-3 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-600';
        });
        btn.className = 'pay-mode-btn py-2.5 px-3 rounded-xl text-xs font-extrabold border-2 border-emerald-600 bg-emerald-50 text-emerald-950';

        const ciPicker = document.getElementById('charge-indicator-picker');
        const pmPicker = document.getElementById('payment-method-picker');
        const descInp = document.getElementById('pay-desc-input');

        if (mode === 'charge') {
            ciPicker.classList.remove('hidden');
            pmPicker.classList.add('hidden');
            descInp.value = '';
        } else {
            ciPicker.classList.add('hidden');
            pmPicker.classList.remove('hidden');
            descInp.value = 'Pembayaran Termin / Pelunasan';
        }
    }

    function pickPayMethod(btn, method) {
        document.getElementById('pay-pm-input').value = method;
        document.querySelectorAll('.pm-direct-btn').forEach(b => {
            b.className = 'pm-direct-btn py-2.5 px-2 rounded-xl text-xs font-bold border border-slate-300 bg-white text-slate-700';
        });
        btn.className = 'pm-direct-btn py-2.5 px-2 rounded-xl text-xs font-extrabold border-2 border-emerald-600 bg-emerald-600 text-white shadow-xs';
    }

    function applyChargeIndicator(sel) {
        if (!sel.value) return;
        const opt = sel.options[sel.selectedIndex];
        const amt = parseFloat(sel.value || 0);
        document.getElementById('pay-desc-input').value = opt.dataset.name || '';
        document.getElementById('pay-amount-raw').value = amt;
        document.getElementById('pay-amount-display').value = fmtTitik(amt);

        const box = document.getElementById('pay-change-box');
        box.className = 'p-3 rounded-xl bg-amber-50 border border-amber-300 text-xs font-extrabold flex items-center justify-between text-amber-950';
        box.innerHTML = '<span>Tambahan Indikator Charge:</span><span>+ Rp ' + fmtTitik(amt) + '</span>';
    }

    function setPayExact(balance) {
        const disp = document.getElementById('pay-amount-display');
        disp.value = fmtTitik(balance);
        onPayAmountInput(disp, balance);
    }

    function onPayAmountInput(inp, balance) {
        const digits = inp.value.replace(/\D/g, '');
        const num = digits ? parseInt(digits, 10) : 0;
        inp.value = digits ? fmtTitik(num) : '';
        document.getElementById('pay-amount-raw').value = num > 0 ? num : '';

        const mode = document.getElementById('pay-type-input').value;
        const box = document.getElementById('pay-change-box');
        if (mode === 'charge') {
            box.className = 'p-3 rounded-xl bg-amber-50 border border-amber-300 text-xs font-extrabold flex items-center justify-between text-amber-950';
            box.innerHTML = '<span>Tambahan Indikator Charge:</span><span>+ Rp ' + fmtTitik(num) + '</span>';
            return;
        }

        if (num > balance && balance > 0) {
            const change = num - balance;
            box.className = 'p-3.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold flex items-center justify-between shadow-sm';
            box.innerHTML = '<span>KEMBALIAN TAMU:</span><span class="text-sm">Rp ' + fmtTitik(change) + '</span>';
        } else if (num === balance && balance > 0) {
            box.className = 'p-3 rounded-xl bg-emerald-100 border border-emerald-300 text-xs font-extrabold flex items-center justify-between text-emerald-950';
            box.innerHTML = '<span>✓ STATUS PELUNASAN:</span><span>LUNAS PAS (Kembalian Rp 0)</span>';
        } else {
            const sisa = Math.max(0, balance - num);
            box.className = 'p-3 rounded-xl bg-amber-50 border border-amber-300 text-xs font-extrabold flex items-center justify-between text-amber-950';
            box.innerHTML = '<span>Pembayaran Termin &bull; Sisa Setelah Ini:</span><span>Rp ' + fmtTitik(sisa) + '</span>';
        }
    }
    </script>
    </div>
    {{-- Mobile Friendly Floating Bottom Back Bar --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-xs border-t border-slate-200 px-4 py-2.5 flex items-center justify-between gap-3 shadow-lg"><button type="button" onclick="smoothGoBack('{{ route('fo.index') }}#inhouse')" class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-emerald-800 hover:bg-emerald-900 active:scale-[0.99] text-white font-bold text-xs shadow-xs transition"><span>←</span>
            <span>Kembali ke FO / In-House</span>
        </button>
        <button type="button" onclick="window.handleSidebarToggle()" class="py-2.5 px-3.5 rounded-xl bg-slate-100 text-slate-800 border border-slate-300 font-bold text-xs">☰ Menu
        </button>
    </div>
</div>
</div>
<!-- UNIFIED_SHELL_END -->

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
</body>
</html>