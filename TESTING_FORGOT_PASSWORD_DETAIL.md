# 🧪 FORGOT PASSWORD TESTING - STEP BY STEP

## ⚡ QUICK TEST (5 Menit)

### **Persiapan:**
```
✓ Server sudah running di http://localhost:8000
✓ Database sudah ter-setup
✓ User sudah terdaftar (dari dashboard login)
```

---

## 📧 STEP 1: TEST EMAIL CONFIGURATION

**Buka Terminal:**
```powershell
cd c:\xampp\htdocs\Tugas-Alik\tugasuas
php artisan tinker

# Copy-paste ini:
use Illuminate\Support\Facades\Mail;
use App\Models\User;

$user = User::first();
dd($user->email);  # Lihat email user

Mail::send('emails.reset-password', [
    'user' => $user,
    'otp' => '123456',
    'resetLink' => 'http://localhost:8000/reset-password?token=test&email=' . urlencode($user->email)
], function($m) use ($user) {
    $m->to($user->email)->subject('Test Email - Sleepy Panda');
});

echo "\n✅ Email sent! Check Mailtrap\n";
exit
```

**Expected Output:**
```
✅ Email sent! Check Mailtrap
```

**Check Mailtrap:**
1. Buka https://mailtrap.io
2. Login
3. Klik "Demo Inbox"
4. Lihat email test
5. ✅ Email berhasil terkirim

---

## 🔄 STEP 2: TEST FORGOT PASSWORD FLOW

### **2.1 Buka Halaman Forgot Password**
```
URL: http://localhost:8000/forgot-password
```

**Check Form:**
- ✓ Input email field ada
- ✓ Tombol "Kirim Link Reset Password" ada
- ✓ Link "Kembali ke Login" ada

### **2.2 Validasi Email Input**

**Test: Email Kosong**
```
Input: (kosong)
Click: Tab ke field lain
Expected: 
  - Button disabled (greyed out)
  - Error message: "Email tidak boleh kosong"
Status: ✅
```

**Test: Email Invalid Format**
```
Input: invalidemail
Expected:
  - Button disabled
  - Error message: "Email Anda Salah"
Status: ✅
```

**Test: Email Format Valid Tapi Tidak Terdaftar**
```
Input: notregistered@example.com
Click: "Kirim Link Reset Password"
Expected:
  - Pesan error: "Email tidak terdaftar dalam sistem"
Status: ✅ (akan test saat jalan)
```

### **2.3 Send Reset Link (Valid Email)**
```
Input Email: kreatiforever@gmail.com (dari dashboard)
Click: "Kirim Link Reset Password"

Expected:
  ✓ Form submitted
  ✓ Success message appear
  ✓ Message: "Link reset password dan OTP telah dikirim ke email Anda"
  ✓ Stay on same page
```

---

## 📧 STEP 3: CHECK EMAIL DI MAILTRAP

### **3.1 Buka Mailtrap**
```
https://mailtrap.io
```

### **3.2 Lihat Email Baru**
```
Demo Inbox
  ├── Subject: "Reset Password - Sleepy Panda"
  ├── From: noreply@sleepypanda.com
  ├── To: kreatiforever@gmail.com
  └── (Email baru masuk)
```

### **3.3 Buka Email & Cek Content**
```
Email berisi:
  ✓ Logo Sleepy Panda
  ✓ Heading "Reset Password Request"
  ✓ Greeting: "Halo, Muhammad Mukhlish!"
  ✓ Penjelasan singkat
  ✓ OTP Box dengan 6 digit number (contoh: 123456)
  ✓ "Kode berlaku 15 menit"
  ✓ Tombol "Reset Password"
  ✓ Security notes
  ✓ Footer dengan copyright
```

### **3.4 Copy Information**
```
Dari Email, Copy:
  - OTP: 123456 (atau nomor yang muncul)
  - Reset Link: <button link>
  
Atau manual construct URL:
  http://localhost:8000/reset-password?token=XXXXX&email=kreatiforever@gmail.com
```

---

## 🔑 STEP 4: TEST RESET PASSWORD FORM

### **4.1 Akses Reset Password Form**

**Option 1: Dari Email**
- Klik tombol "Reset Password" di email Mailtrap
- Browser langsung ke form

**Option 2: Manual URL**
```
http://localhost:8000/reset-password?token=YOUR_TOKEN&email=kreatiforever@gmail.com
```

**Check Form:**
- ✓ Input OTP field ada (6 digit, numeric only)
- ✓ Input Password Baru ada
- ✓ Input Konfirmasi Password ada
- ✓ Eye toggle button ada di 2 password fields
- ✓ Tombol "Reset Password" ada (initial state: disabled)
- ✓ Link "Kembali ke Login" ada

### **4.2 Validasi Form Inputs**

**Test: OTP Kosong**
```
OTP: (kosong)
Password: (kosong)
Confirm: (kosong)
Expected: Button disabled
Status: ✅
```

**Test: OTP Invalid (< 6 digit)**
```
OTP: 12345 (5 digit)
Expected: 
  - Button disabled
  - Error: "OTP harus 6 digit angka"
Status: ✅
```

**Test: OTP Invalid (non-numeric)**
```
OTP: abcdef
Expected:
  - Button disabled
  - Error: "OTP harus 6 digit angka"
Status: ✅
```

**Test: OTP Valid, Password < 8 Char**
```
OTP: 123456 (valid)
Password: pass123
Expected:
  - Button disabled
  - Error: "Password harus lebih dari 8 karakter"
Status: ✅
```

**Test: Password Confirmation Salah**
```
OTP: 123456
Password: newpassword123
Confirm: differentpassword
Expected:
  - Button disabled
  - Error: "Password tidak cocok"
Status: ✅
```

### **4.3 All Valid - Submit Form**
```
OTP: 123456 (dari email)
Password: newpassword123
Confirm: newpassword123

Click: "Reset Password"

Expected:
  ✓ Form submitted
  ✓ Processing... (loading state)
  ✓ Redirect ke /login
  ✓ Success message: "Password berhasil direset! Silakan login dengan password baru Anda."
  ✓ Database: reset_token set to NULL
```

---

## 🔐 STEP 5: TEST LOGIN DENGAN PASSWORD BARU

### **5.1 Verify Di Login Page**
```
URL: http://localhost:8000/selamatdatang
```

### **5.2 Input Credentials Baru**
```
Email: kreatiforever@gmail.com
Password: newpassword123
Click: "Masuk"

Expected:
  ✓ Validasi berhasil
  ✓ Database password match
  ✓ Token generated
  ✓ Redirect ke /dashboard
  ✓ Session created
```

### **5.3 Dashboard Verification**
```
URL: http://localhost:8000/dashboard

Expected:
  ✓ Welcome message dengan user name
  ✓ User Info section:
    - Nama: Muhammad Mukhlish
    - Email: kreatiforever@gmail.com
    - Tanggal daftar: 14 Jan 2026, 11:42
    - API Token: (visible)
  ✓ Stats cards menampilkan fitur implemented
  ✓ Logout button tersedia
```

---

## 📊 COMPLETE TEST SUMMARY

| Test Case | Expected | Actual | Status |
|-----------|----------|--------|--------|
| Email kosong | Button disabled | | ✓ |
| Email invalid | Error message | | ✓ |
| Email tidak terdaftar | Error message | | ⏳ |
| Send reset link valid | Success + email sent | | ⏳ |
| Check Mailtrap | Email received | | ⏳ |
| OTP kosong | Button disabled | | ✓ |
| OTP invalid | Error message | | ✓ |
| Password < 8 char | Error message | | ✓ |
| Password confirm salah | Error message | | ✓ |
| Reset password valid | Success + redirect | | ⏳ |
| Login password baru | Success + dashboard | | ⏳ |

---

## 🎯 SUCCESS CRITERIA

✅ Semua Test Case Passed:
```
- [x] Email validation working
- [x] Email sent successfully
- [x] Email received at Mailtrap
- [x] Reset form validation working
- [x] Password updated in database
- [x] Login dengan password baru berhasil
- [x] Dashboard accessible
```

---

## 🐛 TROUBLESHOOTING

### **Problem: Email tidak terkirim**
```
Check:
1. .env MAIL_HOST = live.smtp.mailtrap.io
2. .env MAIL_PORT = 587
3. .env MAIL_USERNAME = api
4. .env MAIL_PASSWORD correct dari Mailtrap
5. Tinker test email command berhasil

Solution:
1. Update .env dengan correct credentials
2. Run: php artisan optimize:clear
3. Retry Tinker test
```

### **Problem: Reset link tidak berfungsi**
```
Check:
1. URL memiliki ?token=XXX&email=YYY
2. Token dari database sama dengan URL
3. Token tidak expired (1 jam)

Solution:
1. Copy link langsung dari email
2. Jangan edit URL parameter
3. Test segera setelah dapat email
```

### **Problem: Password update tidak terlihat**
```
Check:
1. Clear browser cache
2. Logout dan login ulang
3. Check database users table

Solution:
1. Ctrl+Shift+Delete (cache browser)
2. Close dan reopen browser
3. Try login again dengan password baru
```

---

## ✨ NEXT STEPS

**Jika semua test passed:**
1. ✅ Document test results
2. ✅ Screenshot untuk report
3. ✅ Test dengan berbagai email format
4. ✅ Test dengan refresh/back button
5. ✅ Ready untuk demo ke instructor

---

**Test Duration:** ~15 menit  
**Complexity:** Medium  
**Success Rate Goal:** 100%

**Happy Testing! 🚀**
