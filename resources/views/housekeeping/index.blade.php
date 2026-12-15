<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HMS Housekeeping — Lab Perhotelan Poljan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-mini { width: 5.25rem !important; }
        .sidebar-mini .sidebar-label,
        .sidebar-mini .sidebar-badge,
        .sidebar-mini .sidebar-chevron,
        .sidebar-mini .sidebar-info-box,
        .sidebar-mini .reset-btn-text,
        .sidebar-mini .module-header-label { display: none !important; }
        .sidebar-mini .sidebar-mini-icon { display: inline-block !important; }
        .sidebar-mini .nav-btn { justify-content: center; padding-left: 0.5rem; padding-right: 0.5rem; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

{{-- TOAST NOTIFICATION --}}
<div id="hk-toast" class="fixed top-5 right-5 z-[100] hidden max-w-sm rounded-2xl px-4 py-3.5 shadow-xl border text-sm font-semibold transition-all duration-300"></div>

{{-- FLOATING DELETE CONFIRMATION MODAL --}}
<div id="delete-modal" class="fixed inset-0 z-[90] hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-lg font-bold">🗑️</div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Konfirmasi Hapus Data</h3>
                <p class="text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan</p>
            </div>
        </div>
        <p id="delete-modal-text" class="text-sm text-slate-600 mb-5">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="flex justify-end gap-2.5">
            <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200">Batal</button>
            <button type="button" id="delete-modal-confirm" class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 text-white hover:bg-rose-700 shadow-sm">Ya, Hapus</button>
        </div>
    </div>
</div>

{{-- MODAL EDIT MASTER ITEM --}}
<div id="edit-item-modal" class="fixed inset-0 z-[85] hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-extrabold text-slate-900 text-base">✏️ Edit Master Item HK</h3>
            <button type="button" onclick="closeModal('edit-item-modal')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
        </div>
        <form id="edit-item-form" class="space-y-3">
            <input type="hidden" id="edit-item-id">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kode Item</label>
                    <input type="text" id="edit-item-code" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Satuan</label>
                    <input type="text" id="edit-item-unit" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Barang</label>
                <input type="text" id="edit-item-name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Batas Minimum Stok (Alert)</label>
                <input type="number" min="0" id="edit-item-min" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('edit-item-modal')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-700 text-white hover:bg-emerald-800">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT LOG PEMBERSIHAN --}}
<div id="edit-task-modal" class="fixed inset-0 z-[85] hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-extrabold text-slate-900 text-base">✏️ Edit Log Pembersihan</h3>
            <button type="button" onclick="closeModal('edit-task-modal')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
        </div>
        <form id="edit-task-form" class="space-y-3">
            <input type="hidden" id="edit-task-id">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Petugas / Mahasiswa HK</label>
                <input type="text" id="edit-task-attendant" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Pembersihan</label>
                <select id="edit-task-type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="checkout_clean">Check-Out Cleaning (VD → VC)</option>
                    <option value="makeup_room">Make-Up Room (OD → OC)</option>
                    <option value="deep_clean">General / Deep Cleaning</option>
                    <option value="ooo_release">Perbaikan Selesai (OOO → VC)</option>
                    <option value="status_update">Perubahan Status Cepat</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Amenities / Linen Dipakai</label>
                <input type="text" id="edit-task-amenities" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Catatan</label>
                <textarea id="edit-task-notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('edit-task-modal')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-700 text-white hover:bg-emerald-800">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT LAPORAN L&F / MAINTENANCE --}}
<div id="edit-report-modal" class="fixed inset-0 z-[85] hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-extrabold text-slate-900 text-base">✏️ Edit Laporan HK</h3>
            <button type="button" onclick="closeModal('edit-report-modal')" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
        </div>
        <form id="edit-report-form" class="space-y-3">
            <input type="hidden" id="edit-report-id">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
                    <select id="edit-report-type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="lost_found">Lost & Found</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kamar</label>
                    <select id="edit-report-room" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Area Umum / Non-Kamar</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">Kamar {{ $r->room_number }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Judul Temuan / Kerusakan</label>
                <input type="text" id="edit-report-title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Detail Keterangan</label>
                <textarea id="edit-report-desc" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Pelapor</label>
                    <input type="text" id="edit-report-by" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Status</label>
                    <select id="edit-report-status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="open">Aktif (Open)</option>
                        <option value="resolved">Selesai (Resolved)</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('edit-report-modal')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-700 text-white hover:bg-emerald-800">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL RESET PRAKTIKUM HK --}}
<div id="reset-hk-modal" class="fixed inset-0 z-[85] hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg">🔄</div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Reset Data Simulasi Praktikum HK</h3>
                <p class="text-xs text-slate-500">Siapkan lab untuk sesi kelas praktikum berikutnya</p>
            </div>
        </div>
        <p class="text-xs text-slate-600 mb-4 leading-relaxed">Pilih mode reset data Housekeeping di bawah ini (tidak menghapus data kamar maupun transaksi Front Office):</p>
        <div class="space-y-2.5 mb-5">
            <button type="button" onclick="executeHkReset('logs_only')" class="w-full text-left p-3.5 rounded-xl border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 transition">
                <div class="font-bold text-emerald-900 text-xs">1. Reset Log & Nolkan Stok (Pertahankan Master Item)</div>
                <div class="text-[11px] text-emerald-700 mt-0.5">Menghapus log mutasi, log pembersihan & laporan, serta mereset stok item ke 0.</div>
            </button>
            <button type="button" onclick="executeHkReset('full_wipe')" class="w-full text-left p-3.5 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-100 transition">
                <div class="font-bold text-rose-900 text-xs">2. Kosongkan Semua Data HK (0 Total)</div>
                <div class="text-[11px] text-rose-700 mt-0.5">Menghapus seluruh log, laporan, DAN daftar master Amenities & Linen.</div>
            </button>
        </div>
        <div class="flex justify-end">
            <button type="button" onclick="closeModal('reset-hk-modal')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">Tutup</button>
        </div>
    </div>
</div>

<div class="min-h-screen flex flex-col lg:flex-row">
    {{-- MOBILE BACKDROP --}}
    <div id="sidebar-backdrop" onclick="handleSidebarToggle()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

    {{-- SIDEBAR TERINTEGRASI 2 JUDUL MODUL (FO & HK) --}}
        <aside id="app-sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-72 bg-emerald-900 text-white flex flex-col justify-between transition-all duration-200 -translate-x-full lg:translate-x-0 overflow-y-auto shrink-0 shadow-xl">
        <div>
            <div class="p-4 border-b border-emerald-800 flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 overflow-hidden">
                    @if(file_exists(public_path('images/logo-poljan.png')))
                        <img src="{{ asset('images/logo-poljan.png') }}" alt="Logo" class="w-10 h-10 object-contain shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-amber-400/20 border border-amber-300/40 flex items-center justify-center text-xl shrink-0">🏨</div>
                    @endif
                    <div class="sidebar-label whitespace-nowrap">
                        <div class="font-extrabold text-white leading-tight">HMS Poljan</div>
                        <div class="text-[11px] text-amber-300 font-medium">Lab Perhotelan Terpadu</div>
                    </div>
                </div>
                <button onclick="handleSidebarToggle()" class="lg:hidden text-emerald-200 hover:text-white p-1">✕</button>
            </div>

            <div class="px-3 pt-2.5 pb-1 flex items-center justify-between">
                <span class="sidebar-label text-[10px] font-bold uppercase tracking-widest text-emerald-300/60">Navigasi Modul</span>
                <button type="button" onclick="toggleDesktopSidebarMini()" title="Perkecil / Perlebar Sidebar" class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-950/60 text-emerald-200 hover:bg-emerald-700 hover:text-white transition mx-auto lg:mx-0">
                    <svg id="sidebar-collapse-icon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </button>
            </div>

            <nav id="hk-dynamic-nav" class="p-3 pt-1 space-y-2 text-sm">
                {{-- MODUL 1: FRONT OFFICE (FO) --}}
                <div class="sidebar-group" data-group="modul-fo">
                    <button type="button" onclick="toggleSidebarGroup('modul-fo', this)" title="Front Office (FO)" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-[11px] font-extrabold uppercase tracking-wider text-emerald-200 bg-emerald-950/40 border border-emerald-800/80 hover:bg-emerald-800/70 transition">
                        <span class="sidebar-label truncate">🛎️ Front Office (FO)</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto">🛎️</span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items hidden mt-1.5 space-y-1">
                        <a href="{{ route('fo.index') }}#dashboard" title="Dashboard Utama" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">📊</span>
                            <span class="sidebar-label flex-1 truncate">Dashboard Utama</span>
                        </a>
                        <a href="{{ route('fo.index') }}#lecturer-attendance" title="Presensi Pengajar" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">🎓</span>
                            <span class="sidebar-label flex-1 truncate">Presensi Pengajar</span>
                        </a>
                        <a href="{{ route('fo.index') }}#room-rack" title="Visual Room Rack" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">🛏️</span>
                            <span class="sidebar-label flex-1 truncate">Visual Room Rack</span>
                        </a>
                        <a href="{{ route('fo.index') }}#reservation" title="Reservasi & Walk-In" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">🛎️</span>
                            <span class="sidebar-label flex-1 truncate">Reservasi & Walk-In</span>
                        </a>
                        <a href="{{ route('fo.index') }}#inhouse" title="In-House & Folio" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">🧾</span>
                            <span class="sidebar-label flex-1 truncate">In-House & Folio</span>
                        </a>
                        <a href="{{ route('fo.payments.index') }}" title="Pembayaran & Settlement" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">💳</span>
                            <span class="sidebar-label flex-1 truncate">Pembayaran & Settlement</span>
                        </a>
                        @if(in_array(auth()->user()->role, ['admin', 'master']))
                            <a href="{{ route('fo.charge-indicators.index') }}" title="Indikator Charge" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                                <span class="text-base shrink-0">⚠️</span>
                                <span class="sidebar-label flex-1 truncate">Indikator Charge</span>
                            </a>
                        @endif
                        <a href="{{ route('fo.index') }}#reports" title="Cash Report & CRM" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">💰</span>
                            <span class="sidebar-label flex-1 truncate">Cash Report & CRM</span>
                        </a>
                        <a href="{{ route('fo.index') }}#master-data" title="Master Kamar & Vacation" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">⚙️</span>
                            <span class="sidebar-label flex-1 truncate">Master Kamar & Vacation</span>
                        </a>
                        @if(auth()->user()->isMaster())
                            <a href="{{ route('fo.users.index') }}" title="Database User (Master)" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                                <span class="text-base shrink-0">👑</span>
                                <span class="sidebar-label flex-1 truncate">Database User (Master)</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- MODUL 2: HOUSEKEEPING (HK) --}}
                <div class="sidebar-group pt-2 border-t border-emerald-800/70" data-group="modul-hk">
                    <button type="button" onclick="toggleSidebarGroup('modul-hk', this)" title="Housekeeping (HK)" class="sidebar-group-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-[11px] font-extrabold uppercase tracking-wider text-amber-300 bg-emerald-950/70 border border-emerald-700/70 hover:bg-emerald-950 transition">
                        <span class="sidebar-label truncate">🧹 Housekeeping (HK)</span>
                        <span class="sidebar-mini-icon hidden text-sm mx-auto">🧹</span>
                        <svg class="sidebar-chevron w-3.5 h-3.5 shrink-0 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-group-items mt-1.5 space-y-1">
                        <button type="button" onclick="switchHkTab('room-status')" data-hktab="room-status" title="Room Status Board" class="hk-nav-btn nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition text-left bg-emerald-700 text-white shadow-sm">
                            <span class="text-base shrink-0">🛏️</span>
                            <span class="sidebar-label flex-1 truncate">Room Status Board</span>
                            <span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-amber-500/20 text-amber-200 px-2 py-0.5 rounded-full font-bold">{{ $stats['vacant_dirty'] + $stats['occupied_dirty'] }} Dirty</span>
                        </button>

                        <button type="button" onclick="switchHkTab('amenities')" data-hktab="amenities" title="Amenities & Supplies" class="hk-nav-btn nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">🧴</span>
                            <span class="sidebar-label flex-1 truncate">Amenities & Supplies</span>
                            <span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $amenities->count() }}</span>
                        </button>

                        <button type="button" onclick="switchHkTab('linen')" data-hktab="linen" title="Linen Circulation" class="hk-nav-btn nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">🧺</span>
                            <span class="sidebar-label flex-1 truncate">Linen Circulation</span>
                            <span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $linens->count() }}</span>
                        </button>

                        <button type="button" onclick="switchHkTab('tasks-reports')" data-hktab="tasks-reports" title="Log Tugas & Laporan" class="hk-nav-btn nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800">
                            <span class="text-base shrink-0">📋</span>
                            <span class="sidebar-label flex-1 truncate">Log Tugas & Laporan</span>
                            <span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-rose-500/30 text-rose-200 px-2 py-0.5 rounded-full">{{ $reports->where('status', 'open')->count() }}</span>
                        </button>
                    </div>
                </div>
            </nav>
        </div>

        <div class="p-3.5 border-t border-emerald-800 space-y-2.5">
            <div class="sidebar-info-box bg-emerald-950/60 rounded-xl p-3 text-xs">
                <div class="font-bold text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-amber-300 font-semibold">{{ auth()->user()->roleLabel() }}</div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold bg-rose-500/20 text-rose-200 border border-rose-400/30 hover:bg-rose-500/30 transition flex items-center justify-center gap-1.5">
                    <span>🚪</span>
                    <span class="reset-btn-text">Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT AREA --}}
    <main class="flex-1 min-w-0 p-4 lg:p-7 space-y-6">
        <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-3.5 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button onclick="handleSidebarToggle()" class="p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-emerald-50 transition">☰</button>
                <div>
                    <h1 id="hkPageTitle" class="text-base md:text-lg font-extrabold text-slate-900">Room Status Board</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block">Operasional & Inventaris Housekeeping • Sinkron Real-Time dengan Room Rack FO</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                @if($lowStocks->count() > 0)
                    <button type="button" onclick="switchHkTab('amenities')" class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200 hover:bg-rose-100 transition">
                        <span>⚠️</span>
                        <span>{{ $lowStocks->count() }} Stok Minimum</span>
                    </button>
                @endif
                @if(in_array(auth()->user()->role, ['admin', 'master']))
                    <button type="button" onclick="openModal('reset-hk-modal')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300 hover:bg-amber-200 transition" title="Hapus riwayat dummy/praktikum HK">
                        <span>🔄</span>
                        <span class="hidden sm:inline">Reset Praktikum HK</span>
                    </button>
                @endif
                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    👤 {{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})
                </span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                    {{ now()->format('d M Y') }}
                </span>
            </div>
        </header>

        {{-- KPI SUMMARY CARDS --}}
        <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold text-slate-400 uppercase">Total Kamar</div>
                <div class="text-2xl font-black text-slate-800 mt-1">{{ $stats['total_rooms'] }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Master Rooms FO</div>
            </div>
            <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200 shadow-xs">
                <div class="text-[11px] font-bold text-emerald-700 uppercase">Vacant Clean (VC)</div>
                <div class="text-2xl font-black text-emerald-800 mt-1">{{ $stats['vacant_clean'] }}</div>
                <div class="text-[11px] text-emerald-600 mt-0.5">Siap Dijual FO</div>
            </div>
            <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200 shadow-xs">
                <div class="text-[11px] font-bold text-amber-700 uppercase">Vacant Dirty (VD)</div>
                <div class="text-2xl font-black text-amber-800 mt-1">{{ $stats['vacant_dirty'] }}</div>
                <div class="text-[11px] text-amber-600 mt-0.5">Perlu Dibersihkan</div>
            </div>
            <div class="bg-sky-50 rounded-2xl p-4 border border-sky-200 shadow-xs">
                <div class="text-[11px] font-bold text-sky-700 uppercase">Occupied Clean (OC)</div>
                <div class="text-2xl font-black text-sky-800 mt-1">{{ $stats['occupied_clean'] }}</div>
                <div class="text-[11px] text-sky-600 mt-0.5">Terisi & Bersih</div>
            </div>
            <div class="bg-orange-50 rounded-2xl p-4 border border-orange-200 shadow-xs">
                <div class="text-[11px] font-bold text-orange-700 uppercase">Occupied Dirty (OD)</div>
                <div class="text-2xl font-black text-orange-800 mt-1">{{ $stats['occupied_dirty'] }}</div>
                <div class="text-[11px] text-orange-600 mt-0.5">Perlu Make-Up Room</div>
            </div>
            <div class="bg-rose-50 rounded-2xl p-4 border border-rose-200 shadow-xs">
                <div class="text-[11px] font-bold text-rose-700 uppercase">Out of Order (OOO)</div>
                <div class="text-2xl font-black text-rose-800 mt-1">{{ $stats['out_of_order'] }}</div>
                <div class="text-[11px] text-rose-600 mt-0.5">Rusak / Perbaikan</div>
            </div>
        </section>

        {{-- TAB 1: ROOM STATUS BOARD --}}
        <section id="tab-room-status" class="hk-tab-panel space-y-5">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">🛏️ Room Status Board (Status Kebersihan Kamar)</h2>
                        <p class="text-xs text-slate-500">Klik tombol aksi cepat pada kartu kamar untuk memperbarui status kebersihan langsung ke database FO & mencatat log praktikum.</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5 text-[11px] font-bold">
                        <button type="button" onclick="filterRooms('all', this)" class="room-filter-btn px-3 py-1.5 rounded-lg bg-emerald-800 text-white">Semua</button>
                        <button type="button" onclick="filterRooms('vacant_dirty', this)" class="room-filter-btn px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700">VD (Dirty)</button>
                        <button type="button" onclick="filterRooms('occupied_dirty', this)" class="room-filter-btn px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700">OD (Make-Up)</button>
                        <button type="button" onclick="filterRooms('vacant_clean', this)" class="room-filter-btn px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700">VC (Ready)</button>
                        <button type="button" onclick="filterRooms('out_of_order', this)" class="room-filter-btn px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700">OOO</button>
                    </div>
                </div>

                @if($rooms->isEmpty())
                    <div class="p-8 text-center text-sm text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                        Belum ada data kamar di tabel <code>rooms</code>. Silakan tambahkan kamar melalui menu <strong>Front Office → Master Kamar & Vacation</strong>.
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5">
                        @foreach($rooms as $room)
                            @php
                                $badgeMap = [
                                    'vacant_clean'   => ['VC • Vacant Clean', 'bg-emerald-100 text-emerald-800 border-emerald-300', 'border-emerald-200 bg-emerald-50/40'],
                                    'vacant_dirty'   => ['VD • Vacant Dirty', 'bg-amber-100 text-amber-800 border-amber-300', 'border-amber-300 bg-amber-50/50'],
                                    'occupied_clean' => ['OC • Occupied Clean', 'bg-sky-100 text-sky-800 border-sky-300', 'border-sky-200 bg-sky-50/40'],
                                    'occupied_dirty' => ['OD • Occupied Dirty', 'bg-orange-100 text-orange-800 border-orange-300', 'border-orange-300 bg-orange-50/50'],
                                    'out_of_order'   => ['OOO • Out of Order', 'bg-rose-100 text-rose-800 border-rose-300', 'border-rose-300 bg-rose-50/50'],
                                ];
                                $meta = $badgeMap[$room->status] ?? [$room->status, 'bg-slate-100 text-slate-800', 'border-slate-200'];
                            @endphp
                            <div data-room-status="{{ $room->status }}" class="room-card rounded-2xl p-4 border {{ $meta[2] }} flex flex-col justify-between gap-3 transition hover:shadow-md">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <div class="text-lg font-black text-slate-900">Kamar {{ $room->room_number }}</div>
                                            <div class="text-[11px] font-semibold text-slate-500">Lantai {{ $room->floor }} • {{ $room->roomType->name ?? 'Standard' }}</div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold border {{ $meta[1] }}">{{ $meta[0] }}</span>
                                    </div>
                                    @if($room->activeReservation && $room->activeReservation->guest)
                                        <div class="mt-2.5 px-2.5 py-1.5 rounded-lg bg-white/80 border border-slate-200 text-[11px] text-slate-700">
                                            👤 Tamu: <strong>{{ $room->activeReservation->guest->name }}</strong>
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Aksi Cepat Petugas HK:</div>
                                    <div class="grid grid-cols-2 gap-1.5">
                                        @if($room->status === 'vacant_dirty')
                                            <button type="button" onclick="quickRoomStatus({{ $room->id }}, 'vacant_clean', 'checkout_clean')" class="col-span-2 py-1.5 px-2.5 rounded-lg text-xs font-bold bg-emerald-700 text-white hover:bg-emerald-800">✨ Selesai Bersih (VD → VC)</button>
                                        @elseif($room->status === 'occupied_dirty')
                                            <button type="button" onclick="quickRoomStatus({{ $room->id }}, 'occupied_clean', 'makeup_room')" class="col-span-2 py-1.5 px-2.5 rounded-lg text-xs font-bold bg-sky-700 text-white hover:bg-sky-800">✨ Make-Up Room (OD → OC)</button>
                                        @elseif($room->status === 'out_of_order')
                                            <button type="button" onclick="quickRoomStatus({{ $room->id }}, 'vacant_clean', 'ooo_release')" class="col-span-2 py-1.5 px-2.5 rounded-lg text-xs font-bold bg-emerald-700 text-white hover:bg-emerald-800">🔧 Perbaikan Selesai (→ VC)</button>
                                        @endif

                                        <select onchange="if(this.value){ quickRoomStatus({{ $room->id }}, this.value, 'status_update'); this.value=''; }" class="col-span-2 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700">
                                            <option value="">Ubah Status Manual...</option>
                                            <option value="vacant_clean">VC (Vacant Clean)</option>
                                            <option value="vacant_dirty">VD (Vacant Dirty)</option>
                                            <option value="occupied_clean">OC (Occupied Clean)</option>
                                            <option value="occupied_dirty">OD (Occupied Dirty)</option>
                                            <option value="out_of_order">OOO (Out of Order)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- TAB 2: AMENITIES & GUEST SUPPLIES --}}
        <section id="tab-amenities" class="hk-tab-panel hidden space-y-5">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
                    <h3 class="font-extrabold text-slate-900 text-base mb-1">➕ Tambah Master Amenity</h3>
                    <p class="text-xs text-slate-500 mb-4">Input manual barang perlengkapan tamu (sabun, sampo, dental kit, sandal, air mineral, dll).</p>
                    <form onsubmit="submitItemForm(event, 'amenity')" class="space-y-3">
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Kode</label>
                                <input type="text" name="code" placeholder="AMN-01" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm uppercase">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Satuan</label>
                                <input type="text" name="unit" placeholder="pcs / botol / set" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Amenity</label>
                            <input type="text" name="name" placeholder="Contoh: Sabun Mandi Cair" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Stok Awal</label>
                                <input type="number" min="0" name="stock_clean" value="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Min. Alert</label>
                                <input type="number" min="0" name="min_stock" value="10" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-extrabold bg-emerald-700 text-white hover:bg-emerald-800 shadow-xs">Simpan Master Amenity</button>
                    </form>
                </div>

                <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-slate-200 shadow-xs overflow-x-auto">
                    <h3 class="font-extrabold text-slate-900 text-base mb-1">🧴 Daftar Stok Guest Supplies / Amenities</h3>
                    <p class="text-xs text-slate-500 mb-4">Catat stok masuk (Restock) atau pemakaian kamar (Keluar) secara langsung.</p>

                    @if($amenities->isEmpty())
                        <div class="p-8 text-center text-sm text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                            Belum ada data master Amenities. Silakan tambahkan menggunakan form di sebelah kiri.
                        </div>
                    @else
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500 uppercase text-[11px]">
                                    <th class="py-2.5 px-2">Kode & Nama Item</th>
                                    <th class="py-2.5 px-2 text-center">Stok Tersedia</th>
                                    <th class="py-2.5 px-2">Mutasi Cepat (Masuk / Keluar)</th>
                                    <th class="py-2.5 px-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($amenities as $item)
                                    @php $isLow = $item->stock_clean <= $item->min_stock; @endphp
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="py-3 px-2">
                                            <span class="font-mono font-bold text-emerald-800">{{ $item->code }}</span>
                                            <div class="font-bold text-slate-800 text-sm">{{ $item->name }}</div>
                                            <div class="text-[11px] text-slate-400">Min. alert: {{ $item->min_stock }} {{ $item->unit }}</div>
                                        </td>
                                        <td class="py-3 px-2 text-center">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-extrabold {{ $isLow ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800' }}">
                                                {{ $item->stock_clean }} {{ $item->unit }} @if($isLow) ⚠️ @endif
                                            </span>
                                        </td>
                                        <td class="py-3 px-2">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <input type="number" min="1" value="1" id="qty-amn-{{ $item->id }}" class="w-14 rounded-lg border border-slate-300 px-2 py-1 text-xs font-bold">
                                                <input type="text" placeholder="Kamar" id="room-amn-{{ $item->id }}" class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                                <button type="button" onclick="mutateItem({{ $item->id }}, 'restock', 'amn')" class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white font-bold hover:bg-emerald-800">+ Masuk</button>
                                                <button type="button" onclick="mutateItem({{ $item->id }}, 'consume', 'amn')" class="px-2.5 py-1 rounded-lg bg-amber-500 text-white font-bold hover:bg-amber-600">- Pakai</button>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2 text-right whitespace-nowrap space-x-1">
                                            <button type="button" onclick='openEditItem(@json($item))' class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">Edit</button>
                                            <button type="button" onclick="confirmDelete('/hk/items/{{ $item->id }}', 'Hapus amenity {{ $item->name }}?')" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold hover:bg-rose-200">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </section>

        {{-- TAB 3: LINEN CIRCULATION --}}
        <section id="tab-linen" class="hk-tab-panel hidden space-y-5">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
                    <h3 class="font-extrabold text-slate-900 text-base mb-1">➕ Tambah Master Linen</h3>
                    <p class="text-xs text-slate-500 mb-4">Input manual jenis linen hotel (Sprei, Sarung Bantal, Bath Towel, Bath Mat, Duvet Cover).</p>
                    <form onsubmit="submitItemForm(event, 'linen')" class="space-y-3">
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Kode</label>
                                <input type="text" name="code" placeholder="LIN-01" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm uppercase">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Satuan</label>
                                <input type="text" name="unit" value="lembar" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Linen</label>
                            <input type="text" name="name" placeholder="Contoh: Bed Sheet Double" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label class="block text-[11px] font-bold text-emerald-700 mb-1">Bersih (Clean)</label>
                                <input type="number" min="0" name="stock_clean" value="0" required class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-sky-700 mb-1">Terpasang</label>
                                <input type="number" min="0" name="stock_in_use" value="0" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-amber-700 mb-1">Kotor/Laundry</label>
                                <input type="number" min="0" name="stock_dirty" value="0" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Min. Stok Bersih (Alert)</label>
                            <input type="number" min="0" name="min_stock" value="5" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-extrabold bg-emerald-700 text-white hover:bg-emerald-800 shadow-xs">Simpan Master Linen</button>
                    </form>
                </div>

                <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-slate-200 shadow-xs overflow-x-auto">
                    <h3 class="font-extrabold text-slate-900 text-base mb-1">🧺 Sirkulasi Linen (Clean ↔ In-Use ↔ Dirty/Laundry)</h3>
                    <p class="text-xs text-slate-500 mb-4">Alur perhotelan: Linen <strong>Bersih</strong> dipasang ke kamar (<strong>In-Use</strong>) → dilepas saat cleaning menjadi <strong>Kotor/Laundry</strong> → dicuci selesai kembali ke <strong>Bersih</strong>.</p>

                    @if($linens->isEmpty())
                        <div class="p-8 text-center text-sm text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                            Belum ada data master Linen. Silakan tambahkan menggunakan form di sebelah kiri.
                        </div>
                    @else
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500 uppercase text-[11px]">
                                    <th class="py-2.5 px-2">Linen</th>
                                    <th class="py-2.5 px-2 text-center">Clean</th>
                                    <th class="py-2.5 px-2 text-center">In-Use</th>
                                    <th class="py-2.5 px-2 text-center">Dirty</th>
                                    <th class="py-2.5 px-2">Perpindahan Sirkulasi</th>
                                    <th class="py-2.5 px-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($linens as $item)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="py-3 px-2">
                                            <span class="font-mono font-bold text-emerald-800">{{ $item->code }}</span>
                                            <div class="font-bold text-slate-800">{{ $item->name }}</div>
                                        </td>
                                        <td class="py-3 px-2 text-center"><span class="px-2 py-1 rounded-lg font-extrabold bg-emerald-100 text-emerald-800">{{ $item->stock_clean }}</span></td>
                                        <td class="py-3 px-2 text-center"><span class="px-2 py-1 rounded-lg font-extrabold bg-sky-100 text-sky-800">{{ $item->stock_in_use }}</span></td>
                                        <td class="py-3 px-2 text-center"><span class="px-2 py-1 rounded-lg font-extrabold bg-amber-100 text-amber-800">{{ $item->stock_dirty }}</span></td>
                                        <td class="py-3 px-2">
                                            <div class="flex flex-wrap items-center gap-1">
                                                <input type="number" min="1" value="1" id="qty-lin-{{ $item->id }}" class="w-12 rounded-lg border border-slate-300 px-1.5 py-1 text-xs font-bold">
                                                <button type="button" onclick="mutateItem({{ $item->id }}, 'linen_to_room', 'lin')" class="px-2 py-1 rounded-lg bg-sky-700 text-white font-bold hover:bg-sky-800">→ Kamar</button>
                                                <button type="button" onclick="mutateItem({{ $item->id }}, 'linen_to_dirty', 'lin')" class="px-2 py-1 rounded-lg bg-amber-600 text-white font-bold hover:bg-amber-700">→ Kotor</button>
                                                <button type="button" onclick="mutateItem({{ $item->id }}, 'linen_laundry_done', 'lin')" class="px-2 py-1 rounded-lg bg-emerald-700 text-white font-bold hover:bg-emerald-800">✓ Bersih</button>
                                                <button type="button" onclick="mutateItem({{ $item->id }}, 'restock', 'lin')" class="px-2 py-1 rounded-lg bg-slate-200 text-slate-800 font-bold hover:bg-slate-300">+Beli</button>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2 text-right whitespace-nowrap space-x-1">
                                            <button type="button" onclick='openEditItem(@json($item))' class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">Edit</button>
                                            <button type="button" onclick="confirmDelete('/hk/items/{{ $item->id }}', 'Hapus linen {{ $item->name }}?')" class="px-2 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold hover:bg-rose-200">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs overflow-x-auto">
                <h3 class="font-extrabold text-slate-900 text-sm mb-3">📜 Riwayat Mutasi Stok Amenities & Linen Terbaru</h3>
                @if($stockLogs->isEmpty())
                    <p class="text-xs text-slate-500">Belum ada riwayat mutasi stok.</p>
                @else
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                                <th class="py-2 px-2">Waktu</th>
                                <th class="py-2 px-2">Item</th>
                                <th class="py-2 px-2">Aktivitas</th>
                                <th class="py-2 px-2">Jumlah</th>
                                <th class="py-2 px-2">Kamar / Petugas</th>
                                <th class="py-2 px-2 text-right">Hapus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($stockLogs as $log)
                                <tr>
                                    <td class="py-2 px-2 text-slate-500">{{ $log->created_at->format('d/m H:i') }}</td>
                                    <td class="py-2 px-2 font-bold text-slate-800">{{ $log->item->name ?? '-' }}</td>
                                    <td class="py-2 px-2 uppercase font-semibold text-emerald-700">{{ str_replace('_', ' ', $log->action_type) }}</td>
                                    <td class="py-2 px-2 font-extrabold">{{ $log->qty }} {{ $log->item->unit ?? '' }}</td>
                                    <td class="py-2 px-2 text-slate-600">{{ $log->room_number ? "Kamar {$log->room_number} • " : '' }}{{ $log->actor_name }}</td>
                                    <td class="py-2 px-2 text-right">
                                        <button type="button" onclick="confirmDelete('/hk/stock-logs/{{ $log->id }}', 'Hapus baris riwayat stok ini?')" class="text-rose-600 hover:underline font-bold">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </section>

        {{-- TAB 4: LOG PEMBERSIHAN KAMAR & LAPORAN LOST & FOUND / MAINTENANCE --}}
        <section id="tab-tasks-reports" class="hk-tab-panel hidden space-y-5">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
                    <h3 class="font-extrabold text-slate-900 text-base mb-1">🧹 Catat Log Pembersihan Kamar</h3>
                    <p class="text-xs text-slate-500 mb-4">Pencatatan praktikum mahasiswa saat membersihkan kamar sekaligus memperbarui status kamar.</p>
                    <form id="task-create-form" class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Pilih Kamar</label>
                                <select name="room_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    @foreach($rooms as $r)
                                        <option value="{{ $r->id }}">Kamar {{ $r->room_number }} ({{ strtoupper(str_replace('_', ' ', $r->status)) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Status Akhir Kamar</label>
                                <select name="status_after" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    <option value="vacant_clean">VC (Vacant Clean)</option>
                                    <option value="occupied_clean">OC (Occupied Clean)</option>
                                    <option value="vacant_dirty">VD (Vacant Dirty)</option>
                                    <option value="occupied_dirty">OD (Occupied Dirty)</option>
                                    <option value="out_of_order">OOO (Out of Order)</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Mahasiswa / Attendant</label>
                                <input type="text" name="attendant_name" value="{{ auth()->user()->name }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Tugas</label>
                                <select name="task_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    <option value="checkout_clean">Check-Out Cleaning (VD → VC)</option>
                                    <option value="makeup_room">Make-Up Room (OD → OC)</option>
                                    <option value="deep_clean">General / Deep Cleaning</option>
                                    <option value="ooo_release">Perbaikan Selesai (OOO → VC)</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Amenities & Linen Digunakan</label>
                            <input type="text" name="amenities_used" placeholder="Contoh: 2 Sabun, 2 Sampo, 2 Air Mineral, 1 Set Sprei" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Catatan Kondisi Kamar</label>
                            <input type="text" name="notes" placeholder="Opsional..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-extrabold bg-emerald-700 text-white hover:bg-emerald-800 shadow-xs">Simpan Log Pembersihan</button>
                    </form>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
                    <h3 class="font-extrabold text-slate-900 text-base mb-1">📦 Laporan Lost & Found / Kerusakan (Maintenance)</h3>
                    <p class="text-xs text-slate-500 mb-4">Catat barang tamu tertinggal atau kerusakan fasilitas kamar yang ditemukan petugas HK.</p>
                    <form id="report-create-form" class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Laporan</label>
                                <select name="report_type" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    <option value="lost_found">Lost & Found (Barang Tertinggal)</option>
                                    <option value="maintenance">Maintenance (Kerusakan Fasilitas)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi Kamar</label>
                                <select name="room_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    <option value="">Area Umum / Koridor</option>
                                    @foreach($rooms as $r)
                                        <option value="{{ $r->id }}">Kamar {{ $r->room_number }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Judul Temuan / Kerusakan</label>
                            <input type="text" name="title" placeholder="Contoh: Charger HP tertinggal / AC kamar bocor" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi & Tindak Lanjut</label>
                            <input type="text" name="description" placeholder="Detail ciri barang atau tingkat kerusakan..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3 items-center">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Pelapor</label>
                                <input type="text" name="reported_by" value="{{ auth()->user()->name }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <label class="flex items-center gap-2 pt-4 text-xs font-bold text-rose-700 cursor-pointer">
                                <input type="checkbox" name="set_ooo" value="1" class="rounded border-slate-300 text-rose-600">
                                Ubah kamar jadi OOO
                            </label>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-extrabold bg-amber-500 text-white hover:bg-amber-600 shadow-xs">Simpan Laporan HK</button>
                    </form>
                </div>
            </div>

            {{-- TABEL LOG PEMBERSIHAN KAMAR --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs overflow-x-auto">
                <h3 class="font-extrabold text-slate-900 text-sm mb-3">📋 Riwayat Pembersihan Kamar (Room Attendant Log)</h3>
                @if($tasks->isEmpty())
                    <p class="text-xs text-slate-500">Belum ada log pembersihan kamar tercatat.</p>
                @else
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                                <th class="py-2 px-2">Waktu</th>
                                <th class="py-2 px-2">Kamar</th>
                                <th class="py-2 px-2">Petugas HK</th>
                                <th class="py-2 px-2">Perubahan Status</th>
                                <th class="py-2 px-2">Amenities / Catatan</th>
                                <th class="py-2 px-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($tasks as $task)
                                <tr>
                                    <td class="py-2.5 px-2 text-slate-500">{{ $task->created_at->format('d/m H:i') }}</td>
                                    <td class="py-2.5 px-2 font-extrabold text-slate-900">Kamar {{ $task->room->room_number ?? '-' }}</td>
                                    <td class="py-2.5 px-2 font-semibold">{{ $task->attendant_name }}</td>
                                    <td class="py-2.5 px-2 uppercase font-bold text-emerald-700">{{ str_replace('_', ' ', $task->status_before) }} → {{ str_replace('_', ' ', $task->status_after) }}</td>
                                    <td class="py-2.5 px-2 text-slate-600">{{ $task->amenities_used ?: '-' }} {{ $task->notes ? "({$task->notes})" : '' }}</td>
                                    <td class="py-2.5 px-2 text-right whitespace-nowrap space-x-1">
                                        <button type="button" onclick='openEditTask(@json($task))' class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold">Edit</button>
                                        <button type="button" onclick="confirmDelete('/hk/tasks/{{ $task->id }}', 'Hapus log pembersihan ini?')" class="px-2 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- TABEL LAPORAN LOST & FOUND / MAINTENANCE --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs overflow-x-auto">
                <h3 class="font-extrabold text-slate-900 text-sm mb-3">📦 Daftar Laporan Lost & Found & Maintenance</h3>
                @if($reports->isEmpty())
                    <p class="text-xs text-slate-500">Belum ada laporan Lost & Found maupun Maintenance.</p>
                @else
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                                <th class="py-2 px-2">Kategori</th>
                                <th class="py-2 px-2">Lokasi</th>
                                <th class="py-2 px-2">Temuan / Kerusakan</th>
                                <th class="py-2 px-2">Pelapor</th>
                                <th class="py-2 px-2 text-center">Status</th>
                                <th class="py-2 px-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($reports as $rep)
                                <tr>
                                    <td class="py-2.5 px-2">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $rep->report_type === 'lost_found' ? 'bg-sky-100 text-sky-800' : 'bg-rose-100 text-rose-800' }}">
                                            {{ $rep->report_type === 'lost_found' ? 'Lost & Found' : 'Maintenance' }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-2 font-bold">{{ $rep->room ? "Kamar {$rep->room->room_number}" : 'Area Umum' }}</td>
                                    <td class="py-2.5 px-2">
                                        <div class="font-bold text-slate-900">{{ $rep->title }}</div>
                                        <div class="text-slate-500">{{ $rep->description }}</div>
                                    </td>
                                    <td class="py-2.5 px-2">{{ $rep->reported_by }}</td>
                                    <td class="py-2.5 px-2 text-center">
                                        <button type="button" onclick="toggleReport({{ $rep->id }})" class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $rep->status === 'open' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ $rep->status === 'open' ? '⏳ Aktif (Klik Selesai)' : '✅ Selesai' }}
                                        </button>
                                    </td>
                                    <td class="py-2.5 px-2 text-right whitespace-nowrap space-x-1">
                                        <button type="button" onclick='openEditReport(@json($rep))' class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold">Edit</button>
                                        <button type="button" onclick="confirmDelete('/hk/reports/{{ $rep->id }}', 'Hapus laporan {{ $rep->title }}?')" class="px-2 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </section>
    </main>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

function showToast(msg, ok = true) {
    const el = document.getElementById('hk-toast');
    el.textContent = (ok ? '✅ ' : '⚠️ ') + msg;
    el.className = 'fixed top-5 right-5 z-[100] max-w-sm rounded-2xl px-4 py-3.5 shadow-xl border text-sm font-semibold transition-all duration-300 ' +
        (ok ? 'bg-emerald-900 text-white border-emerald-700' : 'bg-rose-700 text-white border-rose-500');
    el.classList.remove('hidden');
    setTimeout(() => el.classList.add('hidden'), 3200);
}

async function apiReq(url, method = 'POST', payload = null) {
    const opts = {
        method,
        headers: {
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    };
    if (payload) opts.body = JSON.stringify(payload);
    const res = await fetch(url, opts);
    const data = await res.json();
    if (!res.ok || data.success === false) {
        const errMsg = data.message || Object.values(data.errors || {})[0]?.[0] || 'Terjadi kesalahan.';
        showToast(errMsg, false);
        throw new Error(errMsg);
    }
    showToast(data.message || 'Berhasil!');
    setTimeout(() => window.location.reload(), 650);
}

// SIDEBAR & TABS
function handleSidebarToggle() {
    const sb = document.getElementById('app-sidebar');
    const bd = document.getElementById('sidebar-backdrop');
    sb.classList.toggle('-translate-x-full');
    bd.classList.toggle('hidden');
}

function toggleDesktopSidebarMini() {
    document.getElementById('app-sidebar').classList.toggle('sidebar-mini');
    document.getElementById('sidebar-collapse-icon').classList.toggle('rotate-180');
}

function toggleSidebarGroup(group, btn) {
    const wrap = btn.closest('.sidebar-group');
    const items = wrap.querySelector('.sidebar-group-items');
    const chev = wrap.querySelector('.sidebar-chevron');
    items.classList.toggle('hidden');
    chev.classList.toggle('rotate-180');
}

function switchHkTab(tabName) {
    const hkTitles = {'room-status': 'Room Status Board', 'amenities': 'Amenities & Supplies', 'linen': 'Linen Circulation', 'tasks-reports': 'Log Tugas & Laporan'};
    const hkTitleEl = document.getElementById('hkPageTitle');
    if (hkTitleEl && hkTitles[tab]) hkTitleEl.textContent = hkTitles[tab];

    document.querySelectorAll('.hk-tab-panel').forEach(p => p.classList.add('hidden'));
    const target = document.getElementById('tab-' + tabName);
    if (target) target.classList.remove('hidden');

    document.querySelectorAll('.hk-nav-btn').forEach(b => {
        if (b.dataset.hktab === tabName) {
            b.className = 'hk-nav-btn nav-btn w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-bold transition text-left bg-emerald-700 text-white shadow-sm';
        } else {
            b.className = 'hk-nav-btn nav-btn w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800';
        }
    });
    history.replaceState(null, '', '#' + tabName);
}

window.addEventListener('DOMContentLoaded', () => {
    const hash = window.location.hash.replace('#', '');
    if (['room-status', 'amenities', 'linen', 'tasks-reports'].includes(hash)) {
        switchHkTab(hash);
    }
});

// MODALS & DELETE
function openModal(id) {
    const m = document.getElementById(id);
    m.classList.remove('hidden');
    m.classList.add('flex');
}
function closeModal(id) {
    const m = document.getElementById(id);
    m.classList.add('hidden');
    m.classList.remove('flex');
}

let deleteUrl = '';
function confirmDelete(url, text) {
    deleteUrl = url;
    document.getElementById('delete-modal-text').textContent = text;
    openModal('delete-modal');
}
function closeDeleteModal() { closeModal('delete-modal'); }
document.getElementById('delete-modal-confirm').addEventListener('click', () => {
    if (deleteUrl) apiReq(deleteUrl, 'DELETE');
});

// ROOM STATUS & FILTER
function filterRooms(status, btn) {
    document.querySelectorAll('.room-filter-btn').forEach(b => {
        b.className = 'room-filter-btn px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700';
    });
    btn.className = 'room-filter-btn px-3 py-1.5 rounded-lg bg-emerald-800 text-white';
    document.querySelectorAll('.room-card').forEach(c => {
        c.classList.toggle('hidden', status !== 'all' && c.dataset.roomStatus !== status);
    });
}

function quickRoomStatus(roomId, status, taskType) {
    apiReq(`/hk/rooms/${roomId}/status`, 'PATCH', { status, task_type: taskType });
}

// ITEMS CRUD & MUTATE
function submitItemForm(e, category) {
    e.preventDefault();
    const fd = new FormData(e.target);
    const payload = Object.fromEntries(fd.entries());
    payload.category = category;
    apiReq('/hk/items', 'POST', payload);
}

function openEditItem(item) {
    document.getElementById('edit-item-id').value = item.id;
    document.getElementById('edit-item-code').value = item.code;
    document.getElementById('edit-item-name').value = item.name;
    document.getElementById('edit-item-unit').value = item.unit;
    document.getElementById('edit-item-min').value = item.min_stock;
    openModal('edit-item-modal');
}

document.getElementById('edit-item-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const id = document.getElementById('edit-item-id').value;
    apiReq(`/hk/items/${id}`, 'PUT', {
        code: document.getElementById('edit-item-code').value,
        name: document.getElementById('edit-item-name').value,
        unit: document.getElementById('edit-item-unit').value,
        min_stock: document.getElementById('edit-item-min').value,
    });
});

function mutateItem(itemId, actionType, prefix) {
    const qty = parseInt(document.getElementById(`qty-${prefix}-${itemId}`).value || '1', 10);
    const roomEl = document.getElementById(`room-${prefix}-${itemId}`);
    const room_number = roomEl ? roomEl.value : null;
    apiReq(`/hk/items/${itemId}/mutate`, 'POST', { action_type: actionType, qty, room_number });
}

// TASKS CRUD
document.getElementById('task-create-form').addEventListener('submit', (e) => {
    e.preventDefault();
    apiReq('/hk/tasks', 'POST', Object.fromEntries(new FormData(e.target).entries()));
});

function openEditTask(task) {
    document.getElementById('edit-task-id').value = task.id;
    document.getElementById('edit-task-attendant').value = task.attendant_name;
    document.getElementById('edit-task-type').value = task.task_type;
    document.getElementById('edit-task-amenities').value = task.amenities_used || '';
    document.getElementById('edit-task-notes').value = task.notes || '';
    openModal('edit-task-modal');
}

document.getElementById('edit-task-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const id = document.getElementById('edit-task-id').value;
    apiReq(`/hk/tasks/${id}`, 'PUT', {
        attendant_name: document.getElementById('edit-task-attendant').value,
        task_type: document.getElementById('edit-task-type').value,
        amenities_used: document.getElementById('edit-task-amenities').value,
        notes: document.getElementById('edit-task-notes').value,
    });
});

// REPORTS CRUD
document.getElementById('report-create-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const payload = Object.fromEntries(fd.entries());
    payload.set_ooo = fd.get('set_ooo') ? 1 : 0;
    apiReq('/hk/reports', 'POST', payload);
});

function openEditReport(rep) {
    document.getElementById('edit-report-id').value = rep.id;
    document.getElementById('edit-report-type').value = rep.report_type;
    document.getElementById('edit-report-room').value = rep.room_id || '';
    document.getElementById('edit-report-title').value = rep.title;
    document.getElementById('edit-report-desc').value = rep.description || '';
    document.getElementById('edit-report-by').value = rep.reported_by;
    document.getElementById('edit-report-status').value = rep.status;
    openModal('edit-report-modal');
}

document.getElementById('edit-report-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const id = document.getElementById('edit-report-id').value;
    apiReq(`/hk/reports/${id}`, 'PUT', {
        report_type: document.getElementById('edit-report-type').value,
        room_id: document.getElementById('edit-report-room').value || null,
        title: document.getElementById('edit-report-title').value,
        description: document.getElementById('edit-report-desc').value,
        reported_by: document.getElementById('edit-report-by').value,
        status: document.getElementById('edit-report-status').value,
    });
});

function toggleReport(id) {
    apiReq(`/hk/reports/${id}/toggle`, 'PATCH');
}

// RESET PRAKTIKUM HK
function executeHkReset(mode) {
    apiReq('/hk/sandbox/reset', 'POST', { mode });
}
</script>
</body>
</html>
BLADE