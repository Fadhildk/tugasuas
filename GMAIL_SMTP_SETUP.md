# 📧 Gmail SMTP Setup - Panduan Lengkap

Panduan detail untuk setup Gmail SMTP agar email reset password bisa terkirim.

---

## 🔑 Kenapa Gmail?

- **Gratis** untuk pengguna personal
- **Aman** menggunakan encryption TLS
- **Reliable** dengan uptime tinggi
- **Mudah** konfigurasi di Laravel

---

## ✅ Step-by-Step Setup

### Step 1: Aktifkan 2-Step Verification (2FA)

**Tujuan:** Gmail memerlukan 2FA untuk generate App Password

1. Buka https://myaccount.google.com
2. Di menu kiri, klik **"Security"**
3. Scroll ke bagian **"How you sign in to Google"**
4. Cari **"2-Step Verification"** → klik **"Get Started"**
5. Ikuti instruksi verifikasi:
   - Pilih metode: SMS atau Authenticator App
   - Verifikasi nomor/aplikasi
   - Selesai

**Output:** 2FA sudah aktif (bisa dilihat di Security page)

---

### Step 2: Generate App Password

**Tujuan:** Dapatkan 16-character password khusus untuk Laravel

1. Buka https://myaccount.google.com/apppasswords
   - **Catatan:** Hanya muncul jika 2FA sudah aktif
2. Pilih:
   - **Select the app:** "Mail"
   - **Select the device:** "Other (custom name)"
3. Di text field, ketik: **"Sleepy Panda Laravel"**
4. Klik **"Generate"**
5. Gmail akan tampilkan password seperti ini:
   ```
   abcd efgh ijkl mnop
   ```
   - **Copy** password (dengan atau tanpa spasi)
   - **Simpan** di tempat aman (hanya muncul 1x)

---

### Step 3: Update .env File

Buka file `.env` di project root dan update MAIL section:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat_email_anda@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alamat_email_anda@gmail.com
MAIL_FROM_NAME="Sleepy Panda"
```

**Contoh konkret:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=Muhammad.mukhlish@gmail.com
MAIL_PASSWORD=xyzpqrstuvwxyzab
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=Muhammad.mukhlish@gmail.com
MAIL_FROM_NAME="Sleepy Panda"
```

---

### Step 4: Clear Laravel Config Cache

Setelah edit `.env`, **wajib** refresh config Laravel:

```powershell
php artisan config:clear
php artisan config:cache
```

Output:
```
Configuration cached successfully.
```

---

### Step 5: Test Email Sending

Buka PowerShell di folder project:

```powershell
php artisan tinker
```

Lalu jalankan:

```php
>>> Mail::raw('Test dari Sleepy Panda!', function($msg){ $msg->to('tujuan@gmail.com'); });
```

**Jika berhasil:** Tidak ada error message, email langsung terkirim

**Jika error:** Lihat error message di output Tinker

Keluar Tinker: ketik `exit`

---

## 🧪 Test Forgot Password Flow

Setelah Gmail SMTP setup:

1. **Buka** http://localhost:8000/login
2. **Klik** "Lupa Password?"
3. **Input** email terdaftar
4. **Klik** "Kirim Link Reset Password"
5. **Cek Gmail inbox** dalam 5-10 detik
6. **Temukan** email dari "noreply@sleepypanda.com"
7. **Copy OTP** (6 digit dari email)
8. **Klik reset link** atau input manual:
   ```
   http://localhost:8000/reset-password?token=xxx&email=yyy
   ```
9. **Masukkan** OTP & password baru
10. **Klik** "Reset Password"
11. **Login** dengan password baru

---

## ❌ Troubleshooting

### Error: "Failed to authenticate on SMTP server"

**Penyebab:** App Password salah atau tidak di-copy dengan benar

**Solusi:**
1. Buka https://myaccount.google.com/apppasswords
2. Delete app password yang lama
3. Generate app password baru
4. Copy persis-persis (boleh dengan spasi, Laravel akan proses otomatis)
5. Update `.env` dan run `php artisan config:cache`

### Error: "Connection refused port 587"

**Penyebab:** Firewall atau antivirus blocking SMTP

**Solusi:**
1. Cek firewall settings
2. Pastikan antivirus tidak blocking "smtp.gmail.com:587"
3. Coba gunakan VPN jika di network terbatas

### Email terkirim tapi masuk Spam/Promotions

**Normal untuk testing.** Gmail akan reclassify email seiring waktu.

**Solusi:** Buat filter:
1. Buka Gmail
2. Cari email dari "noreply@sleepypanda.com"
3. Klik dropdown → "Add to contacts" / "Mark as not spam"

### 2FA tidak muncul di akun saya

**Penyebab:** Akun Google terlalu baru atau memiliki restrictions

**Solusi:** 
1. Tunggu 24 jam
2. Atau gunakan akun Gmail lain yang sudah mature

---

## 📋 Checklist Gmail Setup

- [ ] Gmail account siap
- [ ] 2FA sudah diaktifkan
- [ ] App Password sudah di-generate
- [ ] `.env` sudah diupdate dengan credentials
- [ ] `php artisan config:cache` sudah dijalankan
- [ ] Test Tinker email berhasil
- [ ] Coba forgot password dari web
- [ ] Email terkirim dan bisa dilihat di Gmail inbox

---

## 🔒 Security Notes

1. **Jangan commit `.env` ke Git**
   - File `.env` sudah di `.gitignore`
   - Hanya `.env.example` yang di-commit

2. **Jangan share App Password**
   - Simpan aman seperti password biasa
   - Jika leak, delete dan generate ulang

3. **2FA tetap aktif**
   - Jaga keamanan akun Gmail Anda
   - 2FA bukan hanya untuk App Password, tapi untuk keseluruhan akun

---

## 🚀 Production Deployment

Untuk production (hosting server):

1. **Update `.env` di server** dengan Gmail credentials
2. **Ensure port 587 accessible** di hosting
3. **Test email** sebelum live
4. **Monitor** error logs untuk debugging

---

## 📞 Reference

- **Gmail Support:** https://support.google.com
- **Laravel Mail Documentation:** https://laravel.com/docs/10.x/mail
- **SMTP Ports Explanation:**
  - Port 25: SMTP (plain, jarang digunakan)
  - Port 587: SMTP TLS (aman, yang kita gunakan)
  - Port 465: SMTPS (SSL, alternative)

---

**Version:** 1.0  
**Last Updated:** 14 Januari 2026
