<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RSHP Universitas Airlangga</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <nav>
    <ul>
      <li><a href="/home">Home</a></li>
      <li><a href="/struktur">Struktur Organisasi</a></li>
      <li><a href="/layanan">Layanan Umum</a></li>
      <li><a href="/visi">Visi, Misi & Tujuan</a></li>
      <li><a href="/login">Login</a></li>
    </ul>
  </nav>

  <main>
    @yield('content')
  </main>

  <footer>
    © 2025 RSHP Universitas Airlangga. Semua Hak Dilindungi.
  </footer>
</body>
</html>
