<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller
{
    // Menampilkan semua data user beserta rolenya
    public function index()
    {
        $user = User::with('role')->get();
        return view('admin.User.index', compact('user'));
    }

    // Menampilkan form tambah user
    public function create()
    {
        $role = User::all();
        return view('admin.User.create', compact('role'));
    }

    // Menyimpan data user baru
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'id_role' => 'required|exists:roles,id',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'id_role' => $request->id_role,
        ]);

        return redirect()->route('admin.User.index')
                         ->with('success', 'User baru berhasil ditambahkan!');
    }
}
