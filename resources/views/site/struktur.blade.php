@extends('site.layout')

@section('content')
<section class="container">
  <h1>STRUKTUR ORGANISASI</h1>

  <div class="struktur-item">
    <h2>Drh. Amar Musa, M.Kes – Direktur</h2>
    <p>Pemimpin visioner dengan pengalaman tinggi dalam pengembangan layanan kesehatan hewan modern.</p>
    <img src="{{ asset('gambar/formal_cowo.jpg') }}" alt="Direktur">
  </div>


  <div class="struktur-item">
    <h2>Drh. Sovia Aribi – Kepala Layanan Medis</h2>
    <p>Spesialis medis veteriner yang memastikan kualitas dan etika dalam pelayanan pasien hewan.</p>
    <img src="{{ asset('gambar/formal_cewe.jpg') }}" alt="Kepala Layanan Medis">
  </div>


</section>
@endsection
