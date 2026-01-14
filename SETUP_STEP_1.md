# 🚀 STEP 1: SETUP DATABASE & PASSPORT - ARAHAN LENGKAP

## ✅ Yang Sudah Berhasil Dikerjakan:

1. ✅ File `.env` sudah dibuat dengan konfigurasi:
   - Database: `sleepypanda`
   - SMTP: Gmail (perlu konfigurasi email Anda)
   - JWT configuration

2. ✅ Composer dependencies sudah terinstall (110 packages)

3. ✅ Laravel application key sudah di-generate

4. ✅ User Model sudah diupdate (tambah kolom `reset_token`)

5. ✅ Migration untuk `reset_token` sudah dibuat

6. ✅ Dokumentasi proyek lengkap sudah dibuat

---

## 📝 YANG PERLU ANDA LAKUKAN SEKARANG:

### **A. Start MySQL Server (XAMPP)**

1. Buka XAMPP Control Panel
2. Klik tombol **START** pada **MySQL**
3. Pastikan statusnya hijau/running

### **B. Buat Database Secara Manual**

**Opsi 1: Via phpMyAdmin**
1. Buka browser, akses: `http://localhost/phpmyadmin`
2. Klik tab **"SQL"**
3. Copy-paste query ini:
```sql
CREATE DATABASE IF NOT EXISTS sleepypanda 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;
```
4. Klik **"Go"** atau **"Jalankan"**

**Opsi 2: Via Terminal (setelah MySQL running)**
```powershell
cd c:\xampp\htdocs\Tugas-Alik\tugasuas
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS sleepypanda CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
```

### **C. Jalankan Migration**

Setelah database dibuat, jalankan migration:
```powershell
cd c:\xampp\htdocs\Tugas-Alik\tugasuas
php artisan migrate
```

Output yang diharapkan:
```
Migration table created successfully.
Migrating: 2014_10_12_000000_create_users_table
Migrated:  2014_10_12_000000_create_users_table
Migrating: 2014_10_12_100000_create_password_reset_tokens_table
Migrated:  2014_10_12_100000_create_password_reset_tokens_table
...
```

### **D. Install Laravel Passport**

```powershell
cd c:\xampp\htdocs\Tugas-Alik\tugasuas
composer require laravel/passport --ignore-platform-req=php
```

Setelah install selesai:
```powershell
php artisan passport:install
```

Output yang diharapkan:
```
Encryption keys generated successfully.
Personal access client created successfully.
Password grant client created successfully.
```

### **E. Configure Passport**

**1. Edit `config/auth.php`**
Cari bagian `'guards'`, ubah driver API menjadi `passport`:
```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    'api' => [
        'driver' => 'passport',  // ubah dari 'sanctum' ke 'passport'
        'provider' => 'users',
    ],
],
```

**2. Edit `app/Models/User.php`**
Tambahkan use statement dan trait:
```php
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    // ...
}
```

**3. Edit `app/Providers/AuthServiceProvider.php`**
Tambahkan:
```php
use Laravel\Passport\Passport;

public function boot(): void
{
    // Passport::routes(); // uncomment jika perlu
    
    Passport::tokensExpireIn(now()->addMinutes(30));
    Passport::refreshTokensExpireIn(now()->addDays(30));
    Passport::personalAccessTokensExpireIn(now()->addMonths(6));
}
```

### **F. Configure SMTP Email**

Edit file `.env`, ganti dengan email Anda:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email-anda@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@sleepypanda.com"
MAIL_FROM_NAME="Sleepy Panda"
```

**Cara Dapatkan App Password Gmail:**
1. Buka: https://myaccount.google.com/security
2. Aktifkan "2-Step Verification"
3. Buka "App Passwords"
4. Generate password untuk "Mail"
5. Copy password 16 karakter dan paste ke `.env`

---

## ✅ VERIFIKASI SETUP

Jalankan command ini untuk verifikasi:
```powershell
# 1. Cek database connection
php artisan migrate:status

# 2. Cek route API
php artisan route:list --path=api

# 3. Cek Passport installation
php artisan passport:client --personal

# 4. Test server
php artisan serve
```

Buka browser: `http://localhost:8000` - harusnya muncul halaman login Sleepy Panda

---

## 🎯 HASIL AKHIR STEP 1

Setelah semua langkah di atas selesai, Anda akan memiliki:

✅ Database `sleepypanda` dengan tabel:
- users (dengan kolom reset_token)
- password_reset_tokens
- failed_jobs
- personal_access_tokens
- oauth_auth_codes
- oauth_access_tokens
- oauth_refresh_tokens
- oauth_clients
- oauth_personal_access_clients

✅ Laravel Passport terinstall dan terkonfigurasi
✅ JWT token dengan expiry 30 menit
✅ SMTP email siap untuk forgot password feature
✅ Environment variables sudah dikonfigurasi

---

## 📞 NEXT STEPS

Setelah Step 1 selesai, beritahu saya dengan mengetik:
**"step 1 selesai"** atau **"lanjut step 2"**

Kita akan lanjut ke:
- ✅ **STEP 2:** Implementasi validasi Login
- ✅ **STEP 3:** Implementasi validasi Registrasi  
- ✅ **STEP 4:** Implementasi Forgot Password dengan SMTP
- ✅ **STEP 5:** Buat Admin Dashboard

---

**Catatan Penting:**
- Pastikan XAMPP (Apache & MySQL) running sebelum testing
- Simpan semua password dan credentials dengan aman
- Jangan commit file `.env` ke Git (sudah ada di `.gitignore`)
