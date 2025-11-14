<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RasHewan;
use App\Models\JenisHewan;

class RasHewanController extends Controller
{
    // Menampilkan semua data ras hewan
    public function index()
    {
        // Dengan relasi ke jenis hewan
        $rasHewan = RasHewan::with('jenisHewan')->get();
        return view('admin.RasHewan.index', compact('rasHewan'));
    }

    // Menampilkan form tambah ras hewan
    public function create()
    {
        $jenisHewan = JenisHewan::all();
        return view('admin.RasHewan.create', compact('jenisHewan'));
    }

    // Menyimpan data ras hewan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_ras' => 'required|string|max:100',
            'id_jenis_hewan' => 'required|exists:jenis_hewan,id',
        ]);

        RasHewan::create([
            'nama_ras' => $request->nama_ras,
            'id_jenis_hewan' => $request->id_jenis_hewan,
        ]);

        return redirect()->route('admin.RasHewan.index')
                         ->with('success', 'Data ras hewan berhasil ditambahkan!');
    }

    // Menampilkan form edit ras hewan
    public function edit($id)
    {
        $rasHewan = RasHewan::findOrFail($id);
        $jenisHewan = JenisHewan::all();

        return view('admin.RasHewan.edit', compact('rasHewan', 'jenisHewan'));
    }

    // Update data ras hewan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ras' => 'required|string|max:100',
            'id_jenis_hewan' => 'required|exists:jenis_hewan,id',
        ]);

        $rasHewan = RasHewan::findOrFail($id);
        $rasHewan->update([
            'nama_ras' => $request->nama_ras,
            'id_jenis_hewan' => $request->id_jenis_hewan,
        ]);

        return redirect()->route('admin.rasHewan.index')
                         ->with('success', 'Data ras hewan berhasil diperbarui!');
    }

    // Menghapus data ras hewan
    public function destroy($id)
    {
        $rasHewan = RasHewan::findOrFail($id);
        $rasHewan->delete();

        return redirect()->route('admin.RasHewan.index')
                         ->with('success', 'Data ras hewan berhasil dihapus!');
    }
}
