<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — PMS Pembelajaran Room Division Prodi Perhotelan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-900 flex flex-col">
    <header class="bg-emerald-950/90 border-b border-emerald-800/50 text-white px-6 py-4 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-black tracking-wide leading-tight">PMS</h1>
            <p class="text-[11px] text-emerald-200/90">Pembelajaran Room Division Prodi Perhotelan</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <div class="text-xs font-extrabold">{{ auth()->user()->name }}</div>
                <div class="text-[10px] text-emerald-300">{{ auth()->user()->roleLabel() }}</div>
            </div>
            @if(in_array(auth()->user()->role, ['admin', 'master']))
                <a href="{{ route('fo.users.index', [], false) }}" class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-xs font-bold transition">Database User</a>
            @endif
            <form action="{{ route('logout', [], false) }}" method="POST">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-bold transition">Keluar</button>
            </form>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-4xl space-y-6">
            <div class="text-center text-white space-y-1">
                <h2 class="text-2xl font-black">Pilih Divisi Praktikum</h2>
                <p class="text-xs text-slate-400">Silakan pilih ruang kerja Front Office (FO) atau Housekeeping (HK).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- KARTU FRONT OFFICE --}}
                <div class="bg-white rounded-3xl p-7 shadow-xl border border-slate-200 flex flex-col justify-between space-y-5">
                    <div class="space-y-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider">Front Office</span>
                        <h3 class="text-2xl font-black text-slate-900">Front Office (FO)</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Modul operasional resepsionis dengan menu lengkap:</p>
                        <ul class="text-xs text-slate-700 space-y-1.5 pt-2">
                            <li class="font-bold">Reservation: <span class="font-normal text-slate-500">Check-In, Guest Account Profil (RSV), Set Room, Set Harga</span></li>
                            <li class="font-bold">In-House: <span class="font-normal text-slate-500">Check-Out, Add Charge, Room Service, Late Check-Out</span></li>
                            <li class="font-bold">Report: <span class="font-normal text-slate-500">Laporan &amp; Settlement Pembayaran</span></li>
                        </ul>
                    </div>
                    <a href="{{ route('fo.index', [], false) }}" class="w-full text-center py-3 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm transition shadow-sm">
                        Masuk Front Office (FO)
                    </a>
                </div>

                {{-- KARTU HOUSEKEEPING --}}
                <div class="bg-white rounded-3xl p-7 shadow-xl border border-slate-200 flex flex-col justify-between space-y-5">
                    <div class="space-y-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-extrabold uppercase tracking-wider">Housekeeping</span>
                        <h3 class="text-2xl font-black text-slate-900">Housekeeping (HK)</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Langsung masuk ke tampilan kamar-kamar dengan 7 status standar:</p>
                        <div class="grid grid-cols-2 gap-1.5 pt-2 text-[11px] font-bold">
                            <span class="px-2 py-1 rounded-lg border border-slate-300 bg-white text-slate-800">VCI (Putih)</span>
                            <span class="px-2 py-1 rounded-lg border border-emerald-300 bg-emerald-100 text-emerald-900">VDI (Hijau)</span>
                            <span class="px-2 py-1 rounded-lg border border-sky-300 bg-sky-100 text-sky-900">VCN (Biru)</span>
                            <span class="px-2 py-1 rounded-lg border border-amber-300 bg-amber-100 text-amber-900">VDN (Kuning)</span>
                            <span class="px-2 py-1 rounded-lg border border-slate-400 bg-slate-200 text-slate-900">OCC (Occupied)</span>
                            <span class="px-2 py-1 rounded-lg border border-purple-300 bg-purple-100 text-purple-900">OCD (Ungu)</span>
                            <span class="px-2 py-1 rounded-lg border border-rose-300 bg-rose-100 text-rose-900 col-span-2 text-center">OO (Merah — Out of Order)</span>
                        </div>
                    </div>
                    <a href="{{ route('hk.index', [], false) }}" class="w-full text-center py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-sm transition shadow-sm">
                        Masuk Housekeeping (HK)
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>