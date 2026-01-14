# 📧 SETUP FORGOT PASSWORD & SMTP - GUIDE LENGKAP

## ✅ Yang Sudah Dikerjakan

1. ✅ AuthController sudah ada method `sendResetLink()` untuk forgot password
2. ✅ Route forgot-password sudah dikonfigurasi
3. ✅ View forgot-password sudah dibuat dengan validasi
4. ✅ Email template sudah dibuat dengan styling profesional
5. ✅ .env sudah dikonfigurasi dengan SMTP

---

## 🔧 OPSI 1: TESTING DENGAN MAILTRAP (REKOMENDASI)

**Advantages:**
- ✅ Gratis dan unlimited emails
- ✅ Tidak perlu credential Google yang rumit
- ✅ Dashboard untuk lihat email yang dikirim
- ✅ Perfect untuk development

### **Step 1: Daftar Mailtrap**
1. Buka: https://mailtrap.io/
2. Sign up dengan email Anda (gratis)
3. Verify email
4. Dashboard → Inboxes → Demo Inbox
5. Integrations → Laravel → Copy credentials

### **Step 2: Update .env**
```env
MAIL_MAILER=smtp
MAIL_HOST=live.smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=api
MAIL_PASSWORD=YOUR_MAILTRAP_PASSWORD
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@sleepypanda.com"
MAIL_FROM_NAME="Sleepy Panda"
```

### **Step 3: Test Email**
```powershell
cd c:\xampp\htdocs\Tugas-Alik\tugasuas

# Jalankan Tinker
php artisan tinker

# Send test email
Mail::send('emails.reset-password', ['user' => ['name' => 'Test'], 'otp' => '123456', 'resetLink' => '#'], function($m) {
    $m->to('test@example.com')->subject('Test Email');
});

# Exit Tinker
exit
```

---

## 🔐 OPSI 2: PRODUCTION DENGAN GMAIL

**Persiapan:**
1. Buka: https://myaccount.google.com/security
2. Enable "2-Step Verification"
3. Buka "App Passwords" (search di security page)
4. Select "Mail" dan "Windows Computer"
5. Generate password 16 karakter
6. Copy dan paste ke .env

### **Update .env:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=xxxx xxxx xxxx xxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="Sleepy Panda"
```

---

## 🧪 TESTING FORGOT PASSWORD

### **Test Case 1: Forgot Password Flow**

1. **Buka halaman login**
   - URL: `http://localhost:8000/selamatdatang`

2. **Klik "Lupa Password?"**
   - Redirect ke: `http://localhost:8000/forgot-password`

3. **Input email yang terdaftar**
   - Email: `kreatiforever@gmail.com` (dari screenshot)
   - Klik tombol "Kirim Link Reset Password"

4. **Hasil yang diharapkan:**
   - ✅ Pesan sukses: "Link reset password dan OTP telah dikirim ke email Anda"
   - ✅ Email masuk ke Mailtrap inbox
   - ✅ Email berisi OTP 6 digit dan reset link

5. **Check Email:**
   - Buka dashboard Mailtrap
   - Lihat email dengan subject "Reset Password - Sleepy Panda"
   - Copy OTP dari email

### **Test Case 2: Validasi Email**

**Email Kosong:**
- Expected: Button disabled, error "Email tidak boleh kosong"

**Email Format Invalid:**
- Input: `invalidemail`
- Expected: Error "Email Anda Salah"

**Email Tidak Terdaftar:**
- Input: `notregistered@example.com`
- Expected: Error "Email tidak terdaftar dalam sistem"

---

## 📊 WORKFLOW LENGKAP

```
Login Page
    ↓
Klik "Lupa Password?"
    ↓
Forgot Password Form
    ↓
Input Email + Validasi
    ↓
Generate OTP (6 digit) + Reset Token
    ↓
Simpan reset_token ke database
    ↓
Kirim Email via SMTP
    ↓
Email Template + OTP diterima
    ↓
User buka email → Click Reset Link
    ↓
Form Reset Password
    ↓
Input Password Baru
    ↓
Verify Token & Update Password
    ↓
Redirect ke Login
    ↓
Login dengan Password Baru
```

---

## 📧 EMAIL TEMPLATE

Email yang dikirim berisi:

```
🐼 Sleepy Panda
Reset Password Request

Halo, Muhammad Mukhlish!

Kami menerima permintaan untuk reset password akun Anda. 
Gunakan OTP berikut untuk melanjutkan:

[OTP: 123456]
(Kode berlaku 15 menit)

Atau klik tombol:
[Reset Password]

Catatan Keamanan:
• Jangan berikan kode OTP ini kepada siapapun
• Jika Anda tidak meminta reset password, abaikan email ini
• Link akan expired dalam 1 jam
```

---

## 🔒 Database Tracking

Tabel `users` sudah ada kolom `reset_token` untuk tracking:

```sql
UPDATE users 
SET reset_token = 'abc123def456...' 
WHERE email = 'user@example.com';
```

---

## 📝 LOG FILES

Cek email logs jika ada error:

```powershell
# Cek Laravel log
Get-Content storage/logs/laravel.log -Tail 50

# Atau real-time monitoring
tail -f storage/logs/laravel.log
```

---

## ✅ CHECKLIST

- [ ] Email configuration di .env sudah benar
- [ ] Mailtrap account sudah dibuat (atau Gmail configured)
- [ ] Test email bisa dikirim dari Tinker
- [ ] Forgot password form bisa diakses
- [ ] Email validation berfungsi dengan baik
- [ ] OTP dan reset link sudah diterima di email
- [ ] Email template sudah tampil dengan benar
- [ ] Reset token sudah disimpan ke database

---

## 🐛 TROUBLESHOOTING

### **Error: "Connection could not be established"**
```
Solusi:
1. Cek .env MAIL_HOST dan MAIL_PORT benar
2. Cek MAIL_USERNAME dan MAIL_PASSWORD benar
3. Cek firewall tidak memblokir port 587
4. Coba test connection dengan telnet:
   telnet live.smtp.mailtrap.io 587
```

### **Email tidak terkirim**
```
Solusi:
1. Cek config/mail.php
2. Cek log file: storage/logs/laravel.log
3. Pastikan APP_ENV=local untuk testing
```

### **OTP tidak muncul di email**
```
Solusi:
1. Cek email template di resources/views/emails/reset-password.blade.php
2. Cek variable $otp sudah di-pass dari controller
3. Cek Mailtrap spam folder
```

---

## 🚀 NEXT STEPS

Setelah SMTP working:

1. **Buat Reset Password Form**
   - Input: email, OTP, password baru
   - Validasi: format password, OTP valid

2. **Implement Reset Password Logic**
   - Verify token & OTP
   - Hash password baru
   - Update database

3. **Redirect ke Login**
   - Dengan pesan sukses
   - User login dengan password baru

---

## 📞 QUICK REFERENCE

| Item | Value |
|------|-------|
| Forgot Password URL | `http://localhost:8000/forgot-password` |
| Send Link URL | POST `/forgot-password` |
| Email Provider | Mailtrap (free) |
| OTP Format | 6 digit number |
| OTP Expiry | 15 minutes |
| Token Expiry | 1 hour |
| Email Subject | "Reset Password - Sleepy Panda" |

---

**Status**: ✅ Siap untuk Testing

Silakan coba forgot password flow dan lapor hasilnya!
