<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="login-wrapper">

<div class="login-card text-center">

<!-- ICON -->
<div class="mb-3">
<img src="{{ asset('assets/logo.png') }}" width="90">
</div>

<h5 class="fw-bold">Masuk menggunakan akun yang<br>sudah kamu daftarkan</h5>

<!-- FORM -->
<form class="mt-4">

<div class="form-group mb-3">
<input type="email" class="form-control input-custom" placeholder="Email">
</div>

<div class="form-group mb-2">
<input type="password" class="form-control input-custom" placeholder="Password">
</div>

<div class="text-end mb-3">
<a href="#" class="forgot-link">Lupa password?</a>
</div>

<button class="btn btn-login w-100">
Masuk
</button>

<p class="mt-3 small-text">
Belum memiliki akun? 
<a href="/register">Daftar sekarang</a>
</p>

</form>

</div>
</div>

</body>
</html>
