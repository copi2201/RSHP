<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    // Menampilkan semua data role
    public function index()
    {
        $role = Role::all();
        return view('admin.Role.index', compact('role'));
    }

    // Menampilkan form tambah role
    public function create()
    {
        return view('admin.Role.create');
    }

    // Menyimpan role baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        Role::create([
            'nama_role' => $request->nama_role,
        ]);

        return redirect()->route('admin.Role.index')
                         ->with('success', 'Data role berhasil ditambahkan!');
    }

    // Menampilkan form edit role
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('admin.Role.edit', compact('role'));
    }

    // Mengupdate data role
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        $role = Role::findOrFail($id);
        $role->update([
            'nama_role' => $request->nama_role,
        ]);

        return redirect()->route('admin.Role.index')
                         ->with('success', 'Data role berhasil diperbarui!');
    }

    // Menghapus data role
    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('admin.Role.index')
                         ->with('success', 'Data role berhasil dihapus!');
    }
}
