<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PMS Pembelajaran Room Division Prodi Perhotelan</title>
    <script src="https://cdn.tailwindcss.com"></script>
<link rel="icon" type="image/png" href="/images/-1.png">
<link rel="apple-touch-icon" href="/images/-1.png">
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-800/40">
        <div class="bg-slate-900 text-center px-6 py-7">
            <img src="/images/-1.png" alt="Logo Poljan" class="w-16 h-16 mx-auto mb-3 object-contain rounded-xl bg-white/10 p-1.5 shadow-sm">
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