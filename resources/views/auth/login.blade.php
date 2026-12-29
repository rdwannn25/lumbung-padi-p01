<!doctype html>
<html lang="id">
<head>
  @include('partials.public-head')
  <title>Masuk · e-Leuit</title>
</head>
<body class="login">
<header class="wrap bar">
  <a href="{{ route('home') }}">@include('partials.brand')</a>
  <div class="tools"><a href="{{ route('home') }}">Kembali ke beranda</a>@include('partials.theme')</div>
</header>
<main class="access">
  <img src="{{ asset('images/leuit.svg') }}" alt="">
  <div>
    <p class="label">Desa Sukamaju</p><h1>Masuk ke e-Leuit</h1>
    <form action="{{ route('login.post') }}" method="post">
      @csrf
      @if($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
      @endif
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required autocomplete="username" value="{{ old('email') }}">
      <label for="password">Kata sandi</label>
      <div class="password"><input id="password" type="password" name="password" required autocomplete="current-password"><button type="button" id="reveal">Lihat</button></div>
      <label class="remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya di perangkat ini</label>
      <button class="btn" type="submit">Masuk <span aria-hidden="true">→</span></button>
    </form>
    @env('local')
      <details><summary>Gunakan akun demo</summary><div class="demo">
        <button data-demo="petani">Petani</button><button data-demo="pengurus">Pengurus</button><button data-demo="admin">Admin desa</button>
      </div></details>
    @endenv
  </div>
</main>
</body>
</html>
