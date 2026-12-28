<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Divisi — PMS Pembelajaran Room Division Prodi Perhotelan</title></div></div>
    <script src="https://cdn.tailwindcss.com"></script>
<link rel="icon" type="image/png" href="/images/-1.png">
<link rel="apple-touch-icon" href="/images/-1.png">
</head>
<body class="min-h-screen bg-slate-950 text-slate-900 flex flex-col">
    <header class="bg-emerald-950/90 border-b border-emerald-800/50 text-white px-6 py-4 flex items-center justify-between">
        <div>
            <div class="flex items-center"><img src="/images/-1.png" alt="Logo Poljan" class="w-10 h-10 object-contain rounded-lg bg-white p-0.5 shadow-xs mr-3 inline-block align-middle"><div><h1 class="text-xl font-black tracking-wide leading-tight">PMS</h1>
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
        <div class="w-full max-w-3xl space-y-6">
            <div class="text-center text-white space-y-1">
                <h2 class="text-2xl font-black">Pilih Divisi Praktikum</h2>
                <p class="text-xs text-slate-400">Silakan pilih ruang kerja Front Office atau Housekeeping.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="{{ route('fo.index', [], false) }}"
                   class="group bg-white hover:bg-emerald-50 rounded-3xl p-10 shadow-xl border border-slate-200 hover:border-emerald-700 flex flex-col items-center justify-center text-center transition">
                    <h3 class="text-2xl font-black text-slate-900 group-hover:text-emerald-900 transition">Front Office</h3>
                    <span class="mt-4 inline-block px-6 py-2.5 rounded-xl bg-emerald-800 group-hover:bg-emerald-900 text-white font-extrabold text-sm transition">
                        Masuk Front Office
                    </span>
                </a>

                <a href="{{ route('hk.index', [], false) }}"
                   class="group bg-white hover:bg-slate-50 rounded-3xl p-10 shadow-xl border border-slate-200 hover:border-slate-800 flex flex-col items-center justify-center text-center transition">
                    <h3 class="text-2xl font-black text-slate-900 transition">Housekeeping</h3>
                    <span class="mt-4 inline-block px-6 py-2.5 rounded-xl bg-slate-900 group-hover:bg-slate-800 text-white font-extrabold text-sm transition">
                        Masuk Housekeeping
                    </span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>