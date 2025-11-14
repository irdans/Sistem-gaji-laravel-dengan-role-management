<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laratrust\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles','karyawan')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        // 👇 Hanya tampilkan karyawan yang BELUM memiliki akun
        $karyawans = Karyawan::whereNull('id_user')->get();
        return view('users.create', compact('roles','karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|exists:roles,name'
        ]);

        // 👇 VALIDASI POINT 13: Setiap karyawan hanya bisa memiliki 1 akun
        if ($request->filled('id_karyawan')) {
            $karyawan = Karyawan::find($request->id_karyawan);
            if ($karyawan && $karyawan->id_user) {
                return back()->withErrors([
                    'id_karyawan' => 'Karyawan ini sudah memiliki akun user!'
                ])->withInput();
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assign role ke user
        $user->syncRoles([$request->role]);

        // 👇 Link user dengan karyawan jika dipilih
        if ($request->filled('id_karyawan')) {
            $k = Karyawan::find($request->id_karyawan);
            if ($k) {
                $k->id_user = $user->id;
                $k->save();
            }
        }

        return redirect()->route('users.index')->with('success','User berhasil dibuat');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        // Karyawan yang belum punya akun + karyawan yang terhubung dengan user ini
        $karyawans = Karyawan::whereNull('id_user')
                        ->orWhere('id_user', $user->id)
                        ->get();
        return view('users.edit', compact('user','roles','karyawans'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6|confirmed',
            'role' => 'required|exists:roles,name'
        ]);

        // 👇 VALIDASI POINT 13: Cek karyawan tidak boleh sudah punya akun (kecuali akun ini sendiri)
        if ($request->filled('id_karyawan')) {
            $karyawan = Karyawan::find($request->id_karyawan);
            if ($karyawan && $karyawan->id_user && $karyawan->id_user != $user->id) {
                return back()->withErrors([
                    'id_karyawan' => 'Karyawan ini sudah memiliki akun user lain!'
                ])->withInput();
            }
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Update role
        $user->syncRoles([$request->role]);

        // 👇 Update linkage ke karyawan
        // Hapus link lama
        $oldKaryawan = Karyawan::where('id_user', $user->id)->first();
        if ($oldKaryawan) {
            $oldKaryawan->id_user = null;
            $oldKaryawan->save();
        }

        // Tambah link baru jika ada
        if ($request->filled('id_karyawan')) {
            $newKaryawan = Karyawan::find($request->id_karyawan);
            if ($newKaryawan) {
                $newKaryawan->id_user = $user->id;
                $newKaryawan->save();
            }
        }

        return redirect()->route('users.index')->with('success','User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        // 👇 Detach dari karyawan jika terhubung
        $k = Karyawan::where('id_user', $user->id)->first();
        if ($k) {
            $k->id_user = null;
            $k->save();
        }

        $user->delete();
        return redirect()->route('users.index')->with('success','User berhasil dihapus');
    }
}