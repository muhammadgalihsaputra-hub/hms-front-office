<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private function authorizeDosenOrMaster(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['master', 'admin'], true)) {
            abort(403, 'Akses ditolak: Halaman ini hanya dapat diakses oleh Dosen atau Developer.');
        }
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return session('active_module', 'fo') === 'hk'
                ? redirect()->route('hk.index')
                : redirect()->route('fo.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($request->input('email'));
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'nidn_nim';

        $credentials = [
            $field => $loginInput,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $mode = in_array($request->input('app_mode'), ['professional', 'practice'], true)
                ? $request->input('app_mode')
                : 'professional';
            $module = in_array($request->input('app_module'), ['fo', 'hk'], true)
                ? $request->input('app_module')
                : 'fo';

            session([
                'app_mode' => $mode,
                'active_module' => $module,
            ]);

            $target = $module === 'hk' ? route('hk.index') : route('fo.index');
            return redirect()->intended($target)->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Email / NIM atau password tidak sesuai.'])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('fo.index');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Registrasi publik KHUSUS untuk Dosen (role = 'admin'). Master/Developer tidak bisa diregister.
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nidn_nim' => 'required|string|max:50',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nidn_nim' => $validated['nidn_nim'],
            'role' => 'admin',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        session(['app_mode' => 'practice', 'active_module' => 'fo']);

        return redirect()->route('fo.index')->with('success', 'Registrasi Dosen berhasil! Selamat datang, ' . $user->name . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($request->input('new_password'))]);
        return back()->with('success', 'Password Anda berhasil diperbarui.');
    }

    public function usersIndex(Request $request)
    {
        $this->authorizeDosenOrMaster();

        $search = trim((string) $request->input('q', ''));
        $roleFilter = $request->input('role', '');

        $query = User::query();
        if (!Auth::user()->isMaster()) {
            $query->where('role', '!=', 'master');
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nidn_nim', 'like', "%{$search}%");
            });
        }
        if (in_array($roleFilter, ['master', 'admin', 'front_office'], true)) {
            $query->where('role', $roleFilter);
        }

        $users = $query->orderByRaw("CASE role WHEN 'master' THEN 1 WHEN 'admin' THEN 2 WHEN 'front_office' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();

        $counts = [
            'total' => Auth::user()->isMaster() ? User::count() : User::where('role', '!=', 'master')->count(),
            'master' => User::where('role', 'master')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'front_office' => User::where('role', 'front_office')->count(),
        ];

        return view('users.index', compact('users', 'counts', 'search', 'roleFilter'));
    }

    public function storeUser(Request $request)
    {
        $this->authorizeDosenOrMaster();

        $allowedRoles = Auth::user()->isMaster() ? 'master,admin,front_office' : 'front_office';
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nidn_nim' => 'nullable|string|max:50',
            'role' => "required|in:{$allowedRoles}",
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nidn_nim' => $validated['nidn_nim'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Akun baru berhasil ditambahkan.');
    }

    public function bulkImportStudents(Request $request)
    {
        $this->authorizeDosenOrMaster();

        $request->validate([
            'students_data' => 'required|string',
        ]);

        $lines = preg_split('/\r\n|\r|\n/', trim($request->input('students_data')));
        $created = 0;
        $skipped = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;

            // Format: NIM, Nama Mahasiswa (dipisah koma atau tab/titik koma)
            $parts = preg_split('/[,;\t]+/', $line, 2);
            $nim = trim($parts[0] ?? '');
            $name = trim($parts[1] ?? '');

            if ($nim === '' || $name === '') {
                $skipped++;
                continue;
            }

            $email = strtolower($nim) . '@pms.ac.id';
            if (User::where('email', $email)->orWhere('nidn_nim', $nim)->exists()) {
                $skipped++;
                continue;
            }

            User::create([
                'name' => $name,
                'email' => $email,
                'nidn_nim' => $nim,
                'role' => 'front_office',
                'password' => Hash::make($nim), // Password default = NIM
            ]);
            $created++;
        }

        return back()->with('success', "Import selesai: {$created} akun mahasiswa berhasil dibuat (password default = NIM). Dilewati: {$skipped}.");
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorizeDosenOrMaster();
        if (!Auth::user()->isMaster() && $user->role === 'master') {
            abort(403, 'Tidak diizinkan mengubah akun Developer.');
        }

        $allowedRoles = Auth::user()->isMaster() ? 'master,admin,front_office' : 'admin,front_office';
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nidn_nim' => 'nullable|string|max:50',
            'role' => "required|in:{$allowedRoles}",
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nidn_nim' => $validated['nidn_nim'] ?? null,
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);
        return back()->with('success', 'Data user ' . $user->name . ' berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $this->authorizeDosenOrMaster();
        if (!Auth::user()->isMaster() && $user->role === 'master') {
            abort(403, 'Tidak diizinkan menghapus akun Developer.');
        }
        if (Auth::id() === $user->id) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun Anda sendiri yang sedang aktif.']);
        }
        $user->delete();
        return back()->with('success', 'Akun user berhasil dihapus dari database.');
    }
}