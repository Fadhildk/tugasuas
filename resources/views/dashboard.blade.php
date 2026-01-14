<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Sleepy Panda</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.navbar {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.navbar-brand {
    color: white !important;
    font-weight: bold;
    font-size: 1.5rem;
}

.navbar-text {
    color: rgba(255, 255, 255, 0.9) !important;
}

.dashboard-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}

.welcome-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    margin-bottom: 30px;
}

.welcome-card h1 {
    color: #667eea;
    margin-bottom: 10px;
}

.welcome-card p {
    color: #666;
    font-size: 1.1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    text-align: center;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card h3 {
    color: #667eea;
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.stat-card p {
    color: #666;
    font-size: 1rem;
}

.btn-logout {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
    border: none;
    padding: 10px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-logout:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(238, 90, 111, 0.4);
    color: white;
}

.user-info {
    background: rgba(255, 255, 255, 0.1);
    padding: 15px 25px;
    border-radius: 15px;
    display: inline-block;
    margin-top: 20px;
}

.user-info p {
    margin: 5px 0;
    color: #333;
}

.user-info strong {
    color: #667eea;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">
<a class="navbar-brand" href="/dashboard">
🐼 Sleepy Panda
</a>
<div class="ms-auto d-flex align-items-center">
<span class="navbar-text me-3">
Halo, {{ Auth::user()->name }}
</span>
<form method="POST" action="{{ route('logout') }}" style="display: inline;">
@csrf
<button type="submit" class="btn btn-logout">Logout</button>
</form>
</div>
</div>
</nav>

<!-- Dashboard Content -->
<div class="dashboard-container">

<!-- Welcome Card -->
<div class="welcome-card">
<h1>Selamat Datang di Dashboard!</h1>
<p>Sistem autentikasi berhasil dengan OAuth2 & JWT Token</p>

<div class="user-info">
<p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
<p><strong>Email:</strong> {{ Auth::user()->email }}</p>
<p><strong>Terdaftar sejak:</strong> {{ Auth::user()->created_at->format('d M Y, H:i') }}</p>
@if(session('api_token'))
<p><strong>API Token:</strong> <small style="word-break: break-all;">{{ Str::limit(session('api_token'), 50, '...') }}</small></p>
@endif
</div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
<div class="stat-card">
<h3>✅</h3>
<p><strong>Login Berhasil</strong></p>
<p>Validasi email & password sesuai ketentuan</p>
</div>

<div class="stat-card">
<h3>🔐</h3>
<p><strong>OAuth2 & JWT</strong></p>
<p>Token expire: 30 menit</p>
</div>

<div class="stat-card">
<h3>🛡️</h3>
<p><strong>Password Hashed</strong></p>
<p>Disimpan dengan aman di database</p>
</div>

<div class="stat-card">
<h3>📧</h3>
<p><strong>Email Verified</strong></p>
<p>{{ Auth::user()->email }}</p>
</div>
</div>

<!-- Additional Info -->
<div class="welcome-card mt-4">
<h4 style="color: #667eea; margin-bottom: 15px;">📊 Fitur yang Sudah Diimplementasikan:</h4>
<ul style="color: #666;">
<li>✅ Validasi Login (email format, domain blocking, password min 8 karakter)</li>
<li>✅ Validasi Registrasi (unique email, domain blocking, password confirmation)</li>
<li>✅ Password Hashing (bcrypt algorithm)</li>
<li>✅ JWT Token Authentication (expire 30 menit)</li>
<li>✅ Protected Routes dengan middleware auth</li>
<li>✅ Forgot Password dengan SMTP (OTP & Reset Link)</li>
<li>✅ Dashboard Admin dengan user info</li>
</ul>
</div>

</div>

</body>
</html>
