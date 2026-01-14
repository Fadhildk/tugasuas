# 🐼 SLEEPY PANDA - Getting Started Guide

Panduan lengkap untuk setup dan menjalankan Sleepy Panda di komputer Anda.

---

## 📋 Daftar Isi

1. [Prerequisites](#prerequisites)
2. [Step 1: Clone/Pull Project](#step-1-clonepull-project)
3. [Step 2: Setup Environment](#step-2-setup-environment)
4. [Step 3: Install Dependencies](#step-3-install-dependencies)
5. [Step 4: Database Setup](#step-4-database-setup)
6. [Step 5: Gmail SMTP Setup](#step-5-gmail-smtp-setup)
7. [Step 6: Start Server](#step-6-start-server)
8. [Step 7: Testing](#step-7-testing)
9. [Troubleshooting](#troubleshooting)

---

## 📦 Prerequisites

Pastikan sudah terinstall di komputer:

- **XAMPP** (Apache, MySQL, PHP 8.1+)
- **Git** (untuk clone project)
- **Composer** (PHP package manager)
- **Gmail Account** (untuk SMTP)

### Verifikasi Installation

Buka PowerShell/Terminal dan cek:

```powershell
php --version          # Harus PHP 8.1 atau lebih tinggi
composer --version     # Harus Composer terinstall
mysql --version        # MySQL terinstall
```

---

## Step 1: Clone/Pull Project

### Jika belum punya project (Clone):

```powershell
cd c:\xampp\htdocs
git clone <url_repository> Tugas-Alik
cd Tugas-Alik\tugasuas
```

### Jika sudah ada project (Pull):

```powershell
cd c:\xampp\htdocs\Tugas-Alik\tugasuas
git pull origin main
```

---

## Step 2: Setup Environment

### 2.1 Copy .env.example ke .env

```powershell
copy .env.example .env
```

### 2.2 Generate Application Key

```powershell
php artisan key:generate
```

Output:
```
Application key set successfully.
```

### 2.3 Edit .env file

Buka file `.env` di VS Code dan atur sebagai berikut:

#### Database Configuration:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=sleepypanda
DB_USERNAME=root
DB_PASSWORD=
```

**Catatan:** Port bisa berbeda tergantung XAMPP Anda. Cek di XAMPP Control Panel → MySQL → Port.

#### Gmail SMTP Configuration:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat_gmail_anda@gmail.com
MAIL_PASSWORD=APP_PASSWORD_16_KARAKTER
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alamat_gmail_anda@gmail.com
MAIL_FROM_NAME="Sleepy Panda"
```

**PENTING:** Ganti `alamat_gmail_anda@gmail.com` dan `APP_PASSWORD_16_KARAKTER` dengan data Anda.

---

## Step 3: Install Dependencies

```powershell
composer install
```

Tunggu sampai selesai (sekitar 2-5 menit). Output akhir:
```
Generating optimized autoload files
```

---

## Step 4: Database Setup

### 4.1 Buat Database (MySQL)

1. Buka XAMPP Control Panel
2. Klik "Start" untuk Apache dan MySQL
3. Buka phpMyAdmin (http://localhost/phpmyadmin) atau gunakan command:

```powershell
mysql -u root -h 127.0.0.1 -P 3307
```

```sql
CREATE DATABASE sleepypanda;
EXIT;
```

### 4.2 Run Migrations

```powershell
php artisan migrate
```

Output:
```
Migrating: 2014_10_12_000000_create_users_table
Migrated:  2014_10_12_000000_create_users_table
...
```

Ini akan membuat semua tables yang diperlukan.

---

## Step 5: Gmail SMTP Setup

**Wajib dilakukan agar email reset password bisa dikirim ke Gmail!**

### 5.1 Aktifkan 2FA di Gmail

1. Buka https://myaccount.google.com
2. Klik "Security" di menu kiri
3. Scroll ke "2-Step Verification" → Klik "Get Started"
4. Ikuti proses verifikasi (SMS/authenticator app)

### 5.2 Generate App Password

1. Buka https://myaccount.google.com/apppasswords
2. Device: pilih "Other (custom name)"
3. Name: ketik "Sleepy Panda Laravel"
4. Klik "Generate"
5. Akan muncul 16 karakter password → **Copy dan simpan!**

Contoh: `abcd efgh ijkl mnop` (tanpa spasi → `abcdefghijklmnop`)

### 5.3 Update .env

Edit `.env` file:

```env
MAIL_USERNAME=alamat_gmail_anda@gmail.com
MAIL_PASSWORD=APP_PASSWORD_16_KARAKTER_TANPA_SPASI
MAIL_FROM_ADDRESS=alamat_gmail_anda@gmail.com
```

### 5.4 Clear Config Cache

```powershell
php artisan config:clear
php artisan config:cache
```

---

## Step 6: Start Server

### 6.1 Pastikan Apache & MySQL Berjalan

Di XAMPP Control Panel:
- Apache: **Start**
- MySQL: **Start**

### 6.2 Jalankan Laravel Development Server

```powershell
cd c:\xampp\htdocs\Tugas-Alik\tugasuas
php artisan serve
```

Output:
```
INFO  Server running on [http://127.0.0.1:8000].
```

**Server siap diakses di:** http://localhost:8000

Untuk stop server: tekan `Ctrl+C`

---

## Step 7: Testing

### 7.1 Test Registration

1. Buka http://localhost:8000/register
2. Isi form:
   - Name: `Muhammad Mukhlish`
   - Email: `user@gmail.com` (email valid, jangan @ganteng.com)
   - Password: `Password123` (min 8 karakter)
   - Konfirmasi Password: `Password123`
3. Klik "Daftar"
4. Seharusnya redirect ke login dengan pesan sukses

### 7.2 Test Login

1. Buka http://localhost:8000/login atau http://localhost:8000/selamatdatang
2. Isi form:
   - Email: `user@gmail.com` (dari registrasi)
   - Password: `Password123`
3. Klik "Masuk"
4. Seharusnya masuk ke dashboard dan bisa lihat user info & API token

### 7.3 Test Forgot Password

1. Di login page, klik "Lupa Password?"
2. Input email yang terdaftar: `user@gmail.com`
3. Klik "Kirim Link Reset Password"
4. Seharusnya ada pesan: "Link reset password dan OTP telah dikirim ke email Anda"
5. **Cek Gmail inbox** untuk email dari `noreply@sleepypanda.com`
6. Copy OTP (6 digit) dari email
7. Di form reset password, masukkan:
   - OTP: `(6 digit dari email)`
   - Password Baru: `NewPassword123`
   - Konfirmasi: `NewPassword123`
8. Klik "Reset Password"
9. Seharusnya sukses dan bisa login dengan password baru

### 7.4 Test Logout

1. Di dashboard, klik "Logout"
2. Seharusnya kembali ke login page

---

## 📂 Project Structure

```
tugasuas/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── AuthController.php       # Controller untuk auth
│   └── Models/
│       └── User.php                     # User model
├── resources/
│   └── views/
│       ├── selamatdatang.blade.php      # Login page
│       ├── register.blade.php           # Register page
│       ├── forgot-password.blade.php    # Forgot password page
│       ├── reset-password.blade.php     # Reset password page
│       ├── dashboard.blade.php          # Protected dashboard
│       └── emails/
│           └── reset-password.blade.php # Email template
├── routes/
│   └── web.php                          # Routes definition
├── database/
│   ├── migrations/                      # Database migrations
│   └── seeders/
├── .env                                 # Environment variables
├── .env.example                         # Template .env
└── composer.json                        # PHP dependencies

```

---

## 🔑 Key Features

### 1. **Registration Validation**
- Email format validation
- Domain @ganteng.com blocked
- Password minimum 8 characters
- Password confirmation
- Unique email per user

### 2. **Login System**
- Email & password validation
- JWT token generation (30 minutes expiry)
- Session management
- Logout dengan token cleanup

### 3. **Forgot Password**
- Email verification
- OTP generation (6 digit, 15 min expiry)
- Reset token (60 char, unique per request)
- Gmail SMTP delivery
- Professional email template

### 4. **Dashboard**
- Protected route (auth required)
- User information display
- API token visibility
- Logout button

### 5. **Security Features**
- Password hashing (bcrypt)
- CSRF token protection
- SQL injection prevention (Eloquent ORM)
- Input validation (server & client-side)

---

## 📧 Troubleshooting

### Email tidak terkirim

**Gejala:** "Gagal mengirim email" error saat forgot password

**Solusi:**
1. Pastikan Gmail SMTP credentials di `.env` benar
2. Pastikan 2FA sudah aktif dan App Password sudah generated
3. Pastikan tidak ada spasi di password
4. Clear cache: `php artisan config:cache`
5. Cek logs: `storage/logs/laravel.log`

### Email terkirim tapi tidak masuk Gmail

**Kemungkinan:**
- Gmail spam filter → cek folder "Spam"
- Firewall blocking SMTP → restart Apache

**Solusi:**
```powershell
php artisan config:clear
php artisan config:cache
```

### Database connection error

**Gejala:** "Connection refused" saat migrate

**Solusi:**
1. Pastikan MySQL berjalan (XAMPP Control Panel)
2. Cek port di `.env` (default 3307 atau 3306)
3. Cek DB_USERNAME dan DB_PASSWORD di `.env`
4. Pastikan database `sleepypanda` sudah dibuat

### Server tidak start

**Gejala:** Port 8000 sudah digunakan

**Solusi:**
```powershell
php artisan serve --port=8001
```

atau

```powershell
php artisan serve --port=9000
```

### 404 Not Found

**Gejala:** Routes tidak ketemu

**Solusi:**
```powershell
php artisan route:cache
php artisan config:cache
```

---

## 🚀 Command Reference

```powershell
# Development
php artisan serve                    # Start dev server
php artisan route:list               # List all routes
php artisan migrate                  # Run migrations
php artisan tinker                   # Interactive shell

# Cache & Config
php artisan config:cache             # Cache configuration
php artisan config:clear             # Clear config cache
php artisan cache:clear              # Clear app cache

# Database
php artisan migrate:fresh            # Reset & rerun all migrations
php artisan migrate:rollback         # Rollback last migration

# Logs
tail -f storage/logs/laravel.log     # Watch logs in real-time (Linux/Mac)
Get-Content storage/logs/laravel.log # View logs (PowerShell)

# Composer
composer install                     # Install dependencies
composer update                      # Update dependencies
composer require package_name        # Install new package
```

---

## 📞 Support

Jika ada error yang tidak terdaftar:

1. **Cek file logs:**
   ```
   storage/logs/laravel.log
   ```

2. **Cek error detail:**
   - Aktifkan `APP_DEBUG=true` di `.env`
   - Server akan menampilkan error detail

3. **Clear caches:**
   ```powershell
   php artisan cache:clear
   php artisan config:cache
   ```

4. **Database issue:**
   ```powershell
   php artisan migrate:fresh
   ```

---

## ✅ Checklist Setup Sukses

- [ ] XAMPP Apache & MySQL berjalan
- [ ] Project sudah di-clone/pull
- [ ] `.env` file sudah dibuat dan dikonfigurasi
- [ ] `php artisan key:generate` sudah dijalankan
- [ ] Database `sleepypanda` sudah dibuat
- [ ] `php artisan migrate` berhasil
- [ ] Gmail SMTP credentials sudah diisi di `.env`
- [ ] `php artisan serve` berjalan tanpa error
- [ ] Bisa akses http://localhost:8000
- [ ] Registration berhasil
- [ ] Login berhasil
- [ ] Forgot password email terkirim ke Gmail

---

## 🎉 Selesai!

Sekarang Sleepy Panda siap digunakan! 🐼

Untuk pertanyaan lebih lanjut, hubungi developer atau cek dokumentasi project.

---

**Version:** 1.0  
**Last Updated:** 14 Januari 2026  
**Maintainer:** Muhammad Mukhlish
