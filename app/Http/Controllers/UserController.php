<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id_user')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'     => ['required', 'string', 'max:50', 'unique:tb_user,username'],
            'password'     => ['required', 'string', 'min:6'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'level'        => ['required', 'in:Admin,Petugas'],
        ]);

        User::create([
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'nama_lengkap' => $request->nama_lengkap,
            'level'        => $request->level,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username'     => ['required', 'string', 'max:50', 'unique:tb_user,username,' . $user->id_user . ',id_user'],
            'password'     => ['nullable', 'string', 'min:6'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'level'        => ['required', 'in:Admin,Petugas'],
        ]);

        $data = [
            'username'     => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'level'        => $request->level,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id_user === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $adminCount = User::where('level', 'Admin')->count();
        if ($user->level === 'Admin' && $adminCount <= 1) {
            return back()->with('error', 'Minimal harus ada satu Admin.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
