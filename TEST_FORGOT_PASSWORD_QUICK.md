# 🚀 QUICK START: TEST FORGOT PASSWORD & SMTP

## ⚡ QUICK TEST (5 Menit)

### **Step 1: Verify Server Running**
```powershell
# Terminal 1 - cek server
http://localhost:8000
```

### **Step 2: Clear Cache**
```powershell
# Terminal 2 - jalankan command
cd c:\xampp\htdocs\Tugas-Alik\tugasuas
php artisan optimize:clear
```

### **Step 3: Test SMTP Connection**
```powershell
# Masuk Tinker
php artisan tinker

# Test send email
use Illuminate\Support\Facades\Mail;
use App\Models\User;

$user = User::first();

Mail::send('emails.reset-password', [
    'user' => $user,
    'otp' => '123456',
    'resetLink' => 'http://localhost:8000/reset-password?token=test&email='.urlencode($user->email)
], function($m) use ($user) {
    $m->to($user->email)->subject('Test Reset Password');
});

# Exit
exit
```

### **Step 4: Check Email (Mailtrap)**
1. Buka: https://mailtrap.io/
2. Login dengan akun Anda
3. Lihat email di Demo Inbox
4. Copy OTP dari email

### **Step 5: Test Forgot Password Form**
1. Buka: `http://localhost:8000/forgot-password`
2. Input email: `kreatiforever@gmail.com` (dari screenshot)
3. Klik "Kirim Link Reset Password"
4. Check Mailtrap untuk email

### **Step 6: Test Reset Password Form**
1. Dari email di Mailtrap, copy reset link
2. Atau manual akses: 
   ```
   http://localhost:8000/reset-password?token=YOUR_TOKEN&email=kreatiforever@gmail.com
   ```
3. Input OTP dari email
4. Input password baru: `newpassword123`
5. Klik "Reset Password"
6. Should redirect ke login dengan pesan sukses

### **Step 7: Login Dengan Password Baru**
1. Email: `kreatiforever@gmail.com`
2. Password: `newpassword123`
3. ✅ Login berhasil!

---

## 📊 COMPLETE FLOW TEST

### **Scenario: Lupa Password**

```
1. User: Klik "Lupa Password?" di login
   ↓
2. User: Input email → Click "Kirim Link"
   ↓
3. System: Validasi email → Generate OTP & Token
   ↓
4. System: Kirim email via SMTP
   ↓
5. Email received at Mailtrap
   ✅ Subject: "Reset Password - Sleepy Panda"
   ✅ Content: OTP + Reset Link
   ↓
6. User: Click link atau input manual
   ↓
7. User: Form Reset Password
   - Input OTP: 123456
   - Password baru: newpassword123
   - Confirm: newpassword123
   ↓
8. System: Verify token & OTP
   ↓
9. System: Hash password baru → Update database
   ↓
10. System: Clear reset_token
    ↓
11. Redirect: ke /login dengan pesan sukses
    ↓
12. User: Login dengan password baru
    ✅ Success → Dashboard
```

---

## 🧪 TEST CASES

### **✅ Valid Cases:**

**Test 1: Email Kosong**
- Email: (kosong)
- Expected: Button disabled, error "Email tidak boleh kosong"

**Test 2: Email Format Invalid**
- Email: invalidemail
- Expected: Error "Email Anda Salah"

**Test 3: Email Tidak Terdaftar**
- Email: notregistered@example.com
- Expected: Error "Email tidak terdaftar dalam sistem"

**Test 4: Forgot Password Berhasil**
- Email: kreatiforever@gmail.com (dari dashboard login)
- Expected: Success message + email diterima

**Test 5: Reset Password - OTP Invalid**
- OTP: 000000 (salah)
- Expected: Validation error

**Test 6: Reset Password - Password < 8 Char**
- Password: pass123
- Expected: Error "Password harus lebih dari 8 karakter"

**Test 7: Reset Password - Confirm Password Salah**
- Password: newpass123
- Confirm: differentpass
- Expected: Error "Password tidak cocok"

**Test 8: Reset Password Berhasil**
- OTP: 123456 (dari email)
- Password: newpassword123
- Expected: Success → Redirect ke login

**Test 9: Login Dengan Password Baru**
- Email: kreatiforever@gmail.com
- Password: newpassword123
- Expected: Success → Dashboard

---

## 🛠️ TROUBLESHOOTING

### **Email tidak terkirim**

**Error: "Connection could not be established"**
```
Solusi:
1. Cek .env MAIL_HOST = live.smtp.mailtrap.io
2. Cek .env MAIL_PORT = 587
3. Cek MAIL_USERNAME & MAIL_PASSWORD dari Mailtrap
4. Restart Laravel server
```

**Error: "SMTP Authentication failed"**
```
Solusi:
1. Double check MAIL_USERNAME = 'api'
2. Copy MAIL_PASSWORD dari Mailtrap (jangan edit)
3. Cek tidak ada trailing space
```

### **Mailtrap tidak bisa diakses**

**Reset credentials:**
1. Buka https://mailtrap.io/
2. Login → Inboxes → Demo Inbox
3. Tab "Integrations" → Laravel
4. Copy ulang credentials
5. Paste ke .env

### **Reset Link tidak berfungsi**

**Error: "Invalid atau expired reset token"**
```
Solusi:
1. Pastikan token di URL sama dengan database
2. Jangan edit URL setelah reset
3. Cek database reset_token column tidak NULL
```

---

## 📧 EMAIL CONFIGURATION REFERENCE

| Setting | Value |
|---------|-------|
| Provider | Mailtrap (live.smtp.mailtrap.io) |
| Port | 587 |
| Username | api |
| Encryption | tls |
| From Address | noreply@sleepypanda.com |
| From Name | Sleepy Panda |
| OTP Format | 6 digit number |
| OTP Expiry | 15 minutes (set in email) |
| Token Expiry | 1 hour |

---

## ✅ FINAL CHECKLIST

- [ ] Server running di http://localhost:8000
- [ ] Database connected (sleepypanda)
- [ ] User table punya 'reset_token' column
- [ ] .env MAIL_* sudah benar
- [ ] Forgot password form bisa diakses
- [ ] Email validation berfungsi
- [ ] Email terkirim ke Mailtrap
- [ ] Reset password form bisa diakses
- [ ] OTP validation bekerja
- [ ] Password reset berhasil
- [ ] Login dengan password baru berhasil
- [ ] Dashboard tampil dengan benar

---

## 🎉 SELESAI!

Jika semua test cases lulus, Forgot Password & SMTP sudah fully functional!

**Next:** Test di semua scenarios dan dokumentasikan hasilnya.
