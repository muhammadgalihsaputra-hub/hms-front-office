<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private function authorizeMasterOnly(): void
    {
        if (!Auth::check() || !Auth::user()->isMaster()) {
            abort(403, 'Akses ditolak: Halaman & database user hanya dapat diakses oleh role Master (Dosen / Petinggi).');
        }
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('fo.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $mode = in_array($request->input('app_mode'), ['professional', 'practice'], true) ? $request->input('app_mode') : 'professional';
            session(['app_mode' => $mode]);
            return redirect()->intended(route('fo.index'))->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nidn_nim' => 'nullable|string|max:50',
            'role' => 'required|in:master,admin,front_office',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nidn_nim' => $validated['nidn_nim'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
            $mode = in_array($request->input('app_mode'), ['professional', 'practice'], true) ? $request->input('app_mode') : 'professional';
            session(['app_mode' => $mode]);

        return redirect()->route('fo.index')->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function usersIndex(Request $request)
    {
        $this->authorizeMasterOnly();

        $search = trim((string) $request->input('q', ''));
        $roleFilter = $request->input('role', '');

        $query = User::query();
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

        $users = $query->orderByRaw("CASE role WHEN 'master' THEN 1 WHEN 'admin' THEN 2 WHEN 'front_office' THEN 3 ELSE 4 END")->orderBy('name')->get();
        $counts = [
            'total' => User::count(),
            'master' => User::where('role', 'master')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'front_office' => User::where('role', 'front_office')->count(),
        ];

        return view('users.index', compact('users', 'counts', 'search', 'roleFilter'));
    }

    public function storeUser(Request $request)
    {
        $this->authorizeMasterOnly();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nidn_nim' => 'nullable|string|max:50',
            'role' => 'required|in:master,admin,front_office',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nidn_nim' => $validated['nidn_nim'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'User baru berhasil ditambahkan ke database.');
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorizeMasterOnly();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nidn_nim' => 'nullable|string|max:50',
            'role' => 'required|in:master,admin,front_office',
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
        $this->authorizeMasterOnly();

        if (Auth::id() === $user->id) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun Anda sendiri yang sedang aktif.']);
        }
        $user->delete();
        return back()->with('success', 'Akun user berhasil dihapus dari database.');
    }
}