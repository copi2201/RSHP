<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Pemilik;
use App\Models\JenisHewan;
use App\Models\RasHewan;

class PetController extends Controller
{
    // Menampilkan semua data hewan (pet)
    public function index()
    {
        // Eager load relasi agar tidak boros query
        $pet = Pet::with(['pemilik', 'jenisHewan', 'rasHewan'])->get();
        return view('admin.pet.index', compact('pet'));
    }

    // Menampilkan form tambah data pet
    public function create()
    {
        $pemilik = Pemilik::all();
        $jenisHewan = JenisHewan::all();
        $rasHewan = RasHewan::all();

        return view('admin.pet.create', compact('pemilik', 'jenisHewan', 'rasHewan'));
    }

    // Menyimpan data pet baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_hewan' => 'required|string|max:100',
            'id_pemilik' => 'required|exists:pemilik,id',
            'id_jenis_hewan' => 'required|exists:jenis_hewan,id',
            'id_ras_hewan' => 'required|exists:ras_hewan,id',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:10',
        ]);

        Pet::create([
            'nama_hewan' => $request->nama_hewan,
            'id_pemilik' => $request->id_pemilik,
            'id_jenis_hewan' => $request->id_jenis_hewan,
            'id_ras_hewan' => $request->id_ras_hewan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->route('admin.pet.index')
                         ->with('success', 'Data hewan berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        $pemilik = Pemilik::all();
        $jenisHewan = JenisHewan::all();
        $rasHewan = RasHewan::all();

        return view('admin.pet.edit', compact('pet', 'pemilik', 'jenisHewan', 'rasHewan'));
    }

    // Update data pet
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_hewan' => 'required|string|max:100',
            'id_pemilik' => 'required|exists:pemilik,id',
            'id_jenis_hewan' => 'required|exists:jenis_hewan,id',
            'id_ras_hewan' => 'required|exists:ras_hewan,id',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:10',
        ]);

        $pet = Pet::findOrFail($id);
        $pet->update([
            'nama_hewan' => $request->nama_hewan,
            'id_pemilik' => $request->id_pemilik,
            'id_jenis_hewan' => $request->id_jenis_hewan,
            'id_ras_hewan' => $request->id_ras_hewan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->route('admin.pet.index')
                         ->with('success', 'Data hewan berhasil diperbarui!');
    }

    // Menghapus data pet
    public function destroy($id)
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();

        return redirect()->route('admin.pet.index')
                         ->with('success', 'Data hewan berhasil dihapus!');
    }
}
