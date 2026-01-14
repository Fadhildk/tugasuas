<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Sleepy Panda</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">

<style>
.error{
color:#ff5c5c;
font-size:13px;
margin-top:5px;
}
</style>

</head>
<body>

<div class="login-card">

<div class="logo">
<img src="{{ asset('assets/logo.png') }}" alt="logo">
<h4>Sleepy Panda</h4>
<p class="tagline">Buat akun untuk memulai analisa tidur mu</p>
</div>

<form method="POST" action="/register" id="formRegister">
@csrf

<div class="mb-3">
<input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
</div>

<div class="mb-3">
<input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
<div id="emailError" class="error"></div>
</div>

<div class="mb-3">
<input type="password" id="password" name="password" class="form-control" placeholder="Password (min. 8 karakter)" required>
<div id="passError" class="error"></div>
</div>

<div class="mb-3">
<input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
</div>

<button type="submit" id="btnDaftar" class="btn btn-login w-100" disabled>
Daftar
</button>
</form>

<div class="text-center mt-3">
<span style="color: rgba(255, 255, 255, 0.7); font-size: 14px;">Sudah punya akun? </span>
<a href="/login" class="forgot">Masuk</a>
</div>

</div>

<script>
const email = document.getElementById("email");
const password = document.getElementById("password");
const btn = document.getElementById("btnDaftar");

const emailError = document.getElementById("emailError");
const passError = document.getElementById("passError");

function validate(){

let valid = true;

/* 1. Email tidak boleh kosong */
if(email.value === ""){
emailError.innerText = "Username tidak boleh kosong";
valid = false;
}
else{

/* 2. Validasi domain */
if(!email.value.includes("@") || email.value.endsWith("@ganteng.com")){
emailError.innerText = "username/password incorrect";
valid = false;
}
else{
emailError.innerText = "";
}
}

/* 3. Password */
if(password.value === ""){
passError.innerText = "Password tidak boleh kosong";
valid = false;
}
else if(password.value.length <= 8){
passError.innerText = "Password harus lebih dari 8 karakter";
valid = false;
}
else{
passError.innerText = "";
}

btn.disabled = !valid;
}

email.addEventListener("keyup", validate);
password.addEventListener("keyup", validate);
</script>

</body>
</html>
