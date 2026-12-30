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
                    <div class="sidebar-group-items mt-1.5 space-y-1 {{ in_array(auth()->user()->role, ['admin', 'master']) ? '' : 'hidden' }}"><button type="button" onclick="switchTab('room-rack')" data-tab="room-rack" title="Room Available" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Room Available</span>@if(isset($stats['vacant_clean'], $stats['total_rooms']))@if(isset($stats['vacant_clean'], $stats['total_rooms']))<span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ $stats['vacant_clean'] }}/{{ $stats['total_rooms'] }}</span>@endif@endif</button>
                        <button type="button" onclick="switchTab('reservation')" data-tab="reservation" title="Reservation" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Reservation</span></button>
                        <button type="button" onclick="switchTab('inhouse')" data-tab="inhouse" title="In-House" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">In-House</span><span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ isset($reservations) ? $reservations->count() : \App\Models\Reservation::count() }}</span></button>
                        <button type="button" onclick="switchTab('guest-list')" data-tab="guest-list" title="Guest List" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-left text-emerald-100 hover:bg-emerald-800"><span class="sidebar-label flex-1 truncate">Guest List</span><span class="sidebar-badge ml-auto shrink-0 text-[11px] bg-emerald-950/70 text-emerald-200 px-2 py-0.5 rounded-full">{{ isset($guests) ? $guests->count() : \App\Models\Guest::count() }}</span></button>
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

<script>
if (typeof window.switchTab !== "function") {
    window.switchTab = function(tabName) {
        window.location.href = "{{ route("fo.index") }}" + (tabName ? "#" + tabName : "");
    };
}
</script>
