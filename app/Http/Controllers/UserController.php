<?php

namespace App\Http\Controllers;

use App\Models\User;
// use Spatie\Permission\Models\Role; // SALAH jika Anda pakai custom model
use App\Models\Role; // BENAR (Gunakan custom model Role Anda)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Terapkan Policy ke semua method di controller ini.
     */
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    /**
     * Tampilkan halaman daftar user (Read)
     */
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    /**
     * Tampilkan form tambah user (Create)
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name'); // Ambil semua nama role
        return view('users.create', compact('roles'));
    }

    /**
     * Simpan user baru (Create)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role); // Beri role

        return redirect()->route('users.index')
                         ->with('status', 'User baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit user (Update)
     */
    public function edit(User $user)
    {
        $roles = Role::pluck('name', 'name');
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Simpan perubahan user (Update)
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()], // Password boleh kosong
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles([$request->role]); // Sinkronkan role

        return redirect()->route('users.index')
                         ->with('status', 'Data user berhasil diperbarui.');
    }

    /**
     * Hapus user (Delete)
     */
    public function destroy(User $user)
    {
        // Policy sudah dicek, tapi kita cek lagi agar aman
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun Anda sendiri.']);
        }

        $user->delete();

        return redirect()->route('users.index')
                         ->with('status', 'User berhasil dihapus.');
    }
}
