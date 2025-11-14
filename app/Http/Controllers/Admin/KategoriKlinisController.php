<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriKlinis;

class KategoriKlinisController extends Controller
{
    // Menampilkan semua data kategori klinis
    public function index()
    {
        $kategoriKlinis = KategoriKlinis::all();
        return view('admin.KategoriKlinis.index', compact('kategoriKlinis'));
    }

    // Menampilkan form tambah kategori klinis
    public function create()
    {
        return view('admin.KategoriKlinis.create');
    }

    // Menyimpan data kategori klinis baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_klinis' => 'required|string|max:100',
        ]);

        KategoriKlinis::create([
            'nama_kategori_klinis' => $request->nama_kategori_klinis,
        ]);

        return redirect()->route('admin.KategoriKlinis.index')
                         ->with('success', 'Data kategori klinis berhasil ditambahkan!');
    }

    // Menampilkan form edit kategori klinis
    public function edit($id)
    {
        $kategoriKlinis = KategoriKlinis::findOrFail($id);
        return view('admin.KategoriKlinis.edit', compact('kategoriKlinis'));
    }

    // Update data kategori klinis
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori_klinis' => 'required|string|max:100',
        ]);

        $kategoriKlinis = KategoriKlinis::findOrFail($id);
        $kategoriKlinis->update([
            'nama_kategori_klinis' => $request->nama_kategori_klinis,
        ]);

        return redirect()->route('admin.KategoriKlinis.index')
                         ->with('success', 'Data kategori klinis berhasil diperbarui!');
    }

    // Menghapus data kategori klinis
    public function destroy($id)
    {
        $kategoriKlinis = KategoriKlinis::findOrFail($id);
        $kategoriKlinis->delete();

        return redirect()->route('admin.KategoriKlinis.index')
                         ->with('success', 'Data kategori klinis berhasil dihapus!');
    }
}
