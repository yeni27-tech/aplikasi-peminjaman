<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $data = User::all();
        return view('user.index', compact('data'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ]);
        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Tambah User', 'keterangan' => $request->username]);
        return redirect()->route('user.index')->with('success', 'User berhasil ditambah');
    }

    public function edit($id)
    {
        $data = User::findOrFail($id);
        return view('user.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,user',
        ]);
        $user = User::findOrFail($id);
        $user->update($request->only('username', 'email', 'role'));
        if ($request->filled('password')) {
            $user->update(['password' => bcrypt($request->password)]);
        }
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Edit User', 'keterangan' => $user->username]);
        return redirect()->route('user.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => 'Hapus User', 'keterangan' => $user->username]);
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }
}
