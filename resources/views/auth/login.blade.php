<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PMS Pembelajaran Room Division Prodi Perhotelan</title>
    <script src="https://cdn.tailwindcss.com"></script>
<link rel="icon" type="image/png" href="/images/logo-hms.png">
<link rel="apple-touch-icon" href="/images/logo-hms.png">
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">
<!-- PMS Global Loading Screen -->
<div id="pms-loader" style="position:fixed;inset:0;z-index:99999;background:#070b14;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;transition:opacity 0.45s ease,visibility 0.45s ease;">
    <img src="/images/logo-hms.png" alt="Logo Poljan" style="width:76px;height:76px;object-fit:contain;animation:pmsPulse 1.6s ease-in-out infinite;">
    <div style="text-align:center;font-family:ui-sans-serif,system-ui,sans-serif;">
        <div style="font-size:18px;font-weight:800;letter-spacing:0.08em;color:#ffffff;">PMS</div>
        <div style="font-size:11px;font-weight:500;color:#6ee7b7;margin-top:2px;">Pembelajaran Room Division Prodi Perhotelan</div>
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
            <p class="text-[11px] font-medium text-emerald-300 mt-1">Pembelajaran Room Division Prodi Perhotelan</p>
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
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Email atau NIM</label>
                <input type="text" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="Masukkan email atau NIM"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                    placeholder="Masukkan password"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <span>Ingat sesi login</span>
            </label>

            <button type="submit"
                class="w-full py-3 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-sm transition shadow-sm">
                Masuk ke Sistem PMS
            </button>

            <p class="text-center text-xs text-slate-500 pt-2">
                Belum punya akun?
                <a href="{{ route('register', [], false) }}" class="font-extrabold text-emerald-800 hover:underline">Daftar Akun Baru</a>
            </p>
        </form>
    </div>
</body>
</html>