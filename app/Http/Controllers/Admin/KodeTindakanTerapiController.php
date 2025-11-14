<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KodeTindakanTerapi;

class KodeTindakanTerapiController extends Controller
{
    // Menampilkan semua data kode tindakan terapi
    public function index()
    {
        $kodeTindakanTerapi = KodeTindakanTerapi::all();
        return view('admin.KodeTindakanTerapi.index', compact('kodeTindakanTerapi'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('admin.KodeTindakanTerapi.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'kode_tindakan' => 'required|string|max:50',
            'nama_tindakan' => 'required|string|max:255',
            'tarif' => 'required|numeric',
        ]);

        KodeTindakanTerapi::create([
            'kode_tindakan' => $request->kode_tindakan,
            'nama_tindakan' => $request->nama_tindakan,
            'tarif' => $request->tarif,
        ]);

        return redirect()->route('admin.KodeTindakanTerapi.index')
                         ->with('success', 'Data kode tindakan terapi berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $kodeTindakanTerapi = KodeTindakanTerapi::findOrFail($id);
        return view('admin.KodeTindakanTerapi.edit', compact('kodeTindakanTerapi'));
    }

    // Mengupdate data
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_tindakan' => 'required|string|max:50',
            'nama_tindakan' => 'required|string|max:255',
            'tarif' => 'required|numeric',
        ]);

        $kodeTindakanTerapi = KodeTindakanTerapi::findOrFail($id);
        $kodeTindakanTerapi->update([
            'kode_tindakan' => $request->kode_tindakan,
            'nama_tindakan' => $request->nama_tindakan,
            'tarif' => $request->tarif,
        ]);

        return redirect()->route('admin.KodeTindakanTerapi.index')
                         ->with('success', 'Data kode tindakan terapi berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy($id)
    {
        $kodeTindakanTerapi = KodeTindakanTerapi::findOrFail($id);
        $kodeTindakanTerapi->delete();

        return redirect()->route('admin.KodeKindakanTerapi.index')
                         ->with('success', 'Data kode tindakan terapi berhasil dihapus!');
    }
}
