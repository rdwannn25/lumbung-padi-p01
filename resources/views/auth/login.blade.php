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
      <div class="password">
        <input id="password" type="password" name="password" required autocomplete="current-password">
        <button type="button" id="reveal" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" aria-pressed="false">
          <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
          <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9.9 5.2A9.9 9.9 0 0 1 12 5c6 0 9.5 7 9.5 7a16.4 16.4 0 0 1-3.1 4.1"/>
            <path d="M6.6 6.6C4 8.3 2.5 12 2.5 12s3.5 7 9.5 7a9.7 9.7 0 0 0 5.4-1.6"/>
            <path d="M10.6 10.6a2.5 2.5 0 0 0 3.5 3.5"/>
            <path d="M3 3l18 18"/>
          </svg>
        </button>
      </div>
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
