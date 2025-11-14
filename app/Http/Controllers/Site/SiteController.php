<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    // 🏠 Halaman utama
    public function home()
    {
        return view('site.home');
    }

    // 🌟 Halaman visi & misi
    public function visi()
    {
        return view('site.visi');
    }

    // 💼 Halaman layanan
    public function layanan()
    {
        return view('site.layanan');
    }

    // 🧩 Halaman struktur organisasi
    public function struktur()
    {
        return view('site.struktur');
    }

    // 🔐 Halaman login
    public function login()
    {
        return view('site.login');
    }

    // 🧠 Mengecek koneksi database
    public function cekKoneksi()
    {
        try {
            DB::connection()->getPdo();
            return "✅ Koneksi database berhasil!";
        } catch (\Exception $e) {
            return "❌ Gagal terhubung ke database: " . $e->getMessage();
        }
    }
}
