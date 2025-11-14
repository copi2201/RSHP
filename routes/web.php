<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\Admin\JenisHewanController;
use App\Http\Controllers\Admin\RasHewanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KategoriKlinisController;
use App\Http\Controllers\Admin\KodeTindakanTerapiController;
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\Admin\PemilikController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;

Route::get('/cek-koneksi', [SiteController::class, 'cekKoneksi'])->name('site.cek-koneksi');
Route::get('/', [SiteController::class, 'home'])->name('site.home');
Route::get('/home', [SiteController::class, 'home'])->name('site.home');
Route::get('/visi', [SiteController::class, 'visi'])->name('site.visi');
Route::get('/layanan', [SiteController::class, 'layanan'])->name('site.layanan');
Route::get('/struktur', [SiteController::class, 'struktur'])->name('site.struktur');
Route::get('/login', [SiteController::class, 'login'])->name('site.login');

Route::get('/admin/JenisHewan', [JenisHewanController::class, 'index'])->name('admin.JenisHewan.index');
Route::get('/admin/RasHewan', [RasHewanController::class, 'index'])->name('admin.RasHewan.index');
Route::get('/admin/Kategori', [KategoriController::class, 'index'])->name('admin.Kategori.index');
Route::get('/admin/KategoriKlinis', [KategoriKlinisController::class, 'index'])->name('admin.KategoriKlinis.index');
Route::get('/admin/KodeTindakanTerapi', [KodeTindakanTerapiController::class, 'index'])->name('admin.KodeTindakanTerapi.index');
Route::get('/admin/Pet', [PetController::class, 'index'])->name('admin.pet.index');
Route::get('/admin/pemilik', [PemilikController::class, 'index'])->name('admin.pemilik.index');
Route::get('/admin/Role', [RoleController::class, 'index'])->name('admin.Role.index');
Route::get('/admin/User', [UserController::class, 'index'])->name('admin.User.index');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
