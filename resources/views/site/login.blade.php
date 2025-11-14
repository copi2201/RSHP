@extends('site.layout')

@section('content')
<section class="container">
  <h1>Login Pengguna</h1>
  <p>Silakan masuk untuk mengakses sistem RSHP Universitas Airlangga.</p>

  <form action="{{ route('login.process') }}" method="POST" class="login-form">
    @csrf
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" placeholder="Masukkan email" required>
    </div>

    <div class="form-group">
      <label for="password">Kata Sandi</label>
      <input type="password" name="password" id="password" placeholder="Masukkan kata sandi" required>
    </div>

    <button type="submit" class="btn-login">Login</button>
  </form>

  <p class="register-text">
    Belum punya akun? <a href="#">Daftar di sini</a>
  </p>
</section>
@endsection
