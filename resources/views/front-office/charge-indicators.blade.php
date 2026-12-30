<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-hms.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Charge Indicators Master — PMS — Room Division Prodi Perhotelan</title>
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
                    <div class="sidebar-group-items mt-1.5 space-y-1"><a href="{{ route('fo.payments.index') }}" title="FO Cashier & DSR" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">FO Cashier & DSR</span>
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
            <button type="button" onclick="smoothGoBack('{{ route('fo.index') }}#dashboard')" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 border border-slate-200 hover:border-emerald-300 text-xs font-bold transition shrink-0"><span>←</span>
                <span>Back</span>
            </button>
            <div class="min-w-0"><h1 class="text-sm sm:text-base md:text-lg font-extrabold text-slate-900 truncate">Master Indikator Charge</h1>
                <p class="text-[11px] text-slate-500 hidden sm:block truncate">FO Cashier • Service Rates & Extra Charge List</p>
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

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3"><div><h2 class="text-sm font-extrabold text-slate-900">Tambah Indikator Charge Baru</h2>
                <p class="text-xs text-slate-500">Items added here will immediately appear as charge options in Guest Folio & Payments</p>
            </div>
            <form action="{{ route('fo.charge-indicators.store', [], false) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                @csrf
                <input type="text" name="name" required placeholder="Nama indikator charge" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold">
                <select name="category" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold bg-slate-50">
                    <option value="Fasilitas">Fasilitas / Extra</option>
                    <option value="F&B / Minibar">F&B / Minibar</option>
                    <option value="Laundry">Laundry</option>
                    <option value="Denda / Kerusakan">Denda / Kerusakan</option>
                    <option value="Late Check-Out">Late Check-Out</option>
                </select>
                <input type="number" name="default_amount" required min="0" placeholder="Tarif default (Rp)" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold">
                <input type="text" name="description" placeholder="Keterangan ketentuan" class="border border-slate-300 rounded-xl px-3 py-2 text-xs">
                <button type="submit" class="py-2 px-4 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs transition">Save Indicator
                </button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3"><h2 class="text-sm font-extrabold text-slate-900">Active Charge Indicators List ({{ $chargeIndicators->count() }})</h2>
            <div class="overflow-x-auto"><table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                        <tr>
                            <th class="p-3">Nama Indikator Charge</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Tarif Default (Rp)</th>
                            <th class="p-3">Keterangan</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($chargeIndicators as $ci)
                            <tr class="hover:bg-slate-50/70">
                                <form action="{{ route('fo.charge-indicators.update', $ci, false) }}" method="POST">
                                    @csrf @method('PUT')
                                    <td class="p-2.5"><input type="text" name="name" value="{{ $ci->name }}" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-bold w-full"></td>
                                    <td class="p-2.5"><input type="text" name="category" value="{{ $ci->category }}" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-semibold w-36"></td>
                                    <td class="p-2.5"><input type="number" name="default_amount" value="{{ (int) $ci->default_amount }}" required class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-extrabold w-36"></td>
                                    <td class="p-2.5"><input type="text" name="description" value="{{ $ci->description }}" class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs w-full"></td>
                                    <td class="p-2.5 text-right whitespace-nowrap space-x-1">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs">Save</button>
                                </form>
                                <form action="{{ route('fo.charge-indicators.destroy', $ci, false) }}" method="POST" class="inline" data-no-ajax="true">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-700 font-extrabold text-xs">Delete</button>
                                </form>
                                    </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400">No charge indicators yet. Add a new indicator using the form above.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
<div id="hms-delete-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs"><div class="bg-white w-full max-w-md rounded-3xl border border-slate-200 shadow-2xl p-6 space-y-4"><div class="flex items-start gap-3.5"><div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl shrink-0"></div>
            <div class="space-y-1"><h3 id="hms-del-title" class="text-base font-extrabold text-slate-900">Confirm Delete Data</h3>
                <p id="hms-del-msg" class="text-xs text-slate-600 leading-relaxed">Data yang dipilih akan dihapus permanen. Lanjutkan?</p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100"><button type="button" id="hms-del-cancel" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-extrabold">Cancel</button>
            <button type="button" id="hms-del-confirm" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm">Yes, Delete</button>
        </div>
    </div>
</div>
<script>
(function(){
    let targetForm = null;
    document.addEventListener('submit', function(e){
        const f = e.target;
        if (!(f instanceof HTMLFormElement) || f.dataset.hmsConfirmed === '1') return;
        const m = f.querySelector('input[name="_method"]');
        if (m && m.value.toUpperCase() === 'DELETE') {
            e.preventDefault();
            targetForm = f;
            const tr = f.closest('tr');
            const inp = tr ? tr.querySelector('input[type="text"]') : null;
            const lbl = inp && inp.value ? inp.value.trim() : '';
            document.getElementById('hms-del-title').textContent = lbl ? `Delete "${lbl}"?` : 'Confirm Delete Data?';
            document.getElementById('hms-del-msg').textContent = lbl ? `Data "${lbl}" akan dihapus permanen dari sistem. Lanjutkan?` : 'Data yang dipilih akan dihapus permanen. Lanjutkan?';
            const modal = document.getElementById('hms-delete-modal');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
    }, true);
    document.addEventListener('DOMContentLoaded', function(){
        const modal = document.getElementById('hms-delete-modal');
        document.getElementById('hms-del-cancel')?.addEventListener('click', () => { targetForm = null; modal.classList.add('hidden'); modal.classList.remove('flex'); });
        document.getElementById('hms-del-confirm')?.addEventListener('click', () => { if (targetForm) { targetForm.dataset.hmsConfirmed = '1'; targetForm.submit(); } });
    });
})();
</script>
    </div>
    {{-- Mobile Friendly Floating Bottom Back Bar --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-xs border-t border-slate-200 px-4 py-2.5 flex items-center justify-between gap-3 shadow-lg"><button type="button" onclick="smoothGoBack('{{ route('fo.index') }}#dashboard')" class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-emerald-800 hover:bg-emerald-900 active:scale-[0.99] text-white font-bold text-xs shadow-xs transition"><span>←</span>
            <span>Back to Dashboard</span>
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