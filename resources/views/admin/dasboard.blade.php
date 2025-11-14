@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Dashboard Admin RSHP</h2>
    <p>Selamat datang, {{ Auth::user()->name }}!</p>

    <div class="list-group mt-3">
        <a href="{{ route('admin.jenis-hewan.index') }}" class="list-group-item list-group-item-action">🐾 Jenis Hewan</a>
        <a href="{{ route('admin.ras-hewan.index') }}" class="list-group-item list-group-item-action">🐕 Ras Hewan</a>
        <a href="{{ route('admin.kategori.index') }}" class="list-group-item list-group-item-action">📂 Kategori</a>
        <a href="{{ route('admin.kategori-klinis.index') }}" class="list-group-item list-group-item-action">🧬 Kategori Klinis</a>
        <a href="{{ route('admin.kode-tindakan-terapi.index') }}" class="list-group-item list-group-item-action">💊 Kode Tindakan Terapi</a>
        <a href="{{ route('admin.pemilik.index') }}" class="list-group-item list-group-item-action">👤 Pemilik</a>
        <a href="{{ route('admin.pet.index') }}" class="list-group-item list-group-item-action">🐶 Data Pet</a>
    </div>
</div>
@endsection
