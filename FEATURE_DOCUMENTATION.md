# 🐼 Sleepy Panda - Feature Documentation

Dokumentasi lengkap tentang fitur-fitur dan cara penggunaan aplikasi Sleepy Panda.

---

## 📚 Daftar Fitur

1. [User Registration](#user-registration)
2. [User Login](#user-login)
3. [Dashboard](#dashboard)
4. [Forgot Password](#forgot-password)
5. [Logout](#logout)

---

## 👤 User Registration

### Akses
```
http://localhost:8000/register
```

### Tujuan
Membuat akun user baru untuk login ke aplikasi.

### Form Fields

| Field | Requirement | Catatan |
|-------|-------------|---------|
| Name | Required | Nama lengkap user |
| Email | Required, Unique, Format | Tidak boleh @ganteng.com |
| Password | Min 8 chars | Harus kuat |
| Konfirmasi Password | Match dengan Password | Harus sama persis |

### Validasi Client-Side (Real-time)

✅ **Name Field:**
- Tidak boleh kosong

✅ **Email Field:**
- Tidak boleh kosong
- Format harus valid (ada @)
- **Domain @ganteng.com BLOCKED** (error: "username/password incorrect")

✅ **Password Field:**
- Tidak boleh kosong
- Minimum 8 karakter
- Ada button mata untuk toggle visibility

✅ **Konfirmasi Password:**
- Harus match dengan password
- Ada button mata untuk toggle visibility

✅ **Button Submit:**
- Disabled sampai semua validation pass
- Berubah hijau ketika siap

### Validasi Server-Side

```php
- name: required, string, max 255
- email: required, email format, unique di database
- password: required, min 8 chars, confirmed
- domain @ganteng.com: BLOCKED
```

### Success Flow

1. ✅ Semua data valid
2. ✅ Email belum terdaftar di database
3. ✅ Password di-hash dengan bcrypt
4. ✅ User created di database
5. ✅ Redirect ke login dengan success message
6. ✅ Success message: "Registrasi berhasil! Silakan login dengan akun Anda."

### Error Scenarios

| Kondisi | Error Message |
|---------|---------------|
| Email kosong | "Email tidak boleh kosong" |
| Email invalid format | "Email Anda Salah" |
| Email @ganteng.com | "username/password incorrect" |
| Email sudah terdaftar | "Email sudah terdaftar" |
| Password < 8 | "Password harus lebih dari 8 karakter" |
| Password tidak cocok | "Konfirmasi password tidak cocok" |

---

## 🔐 User Login

### Akses
```
http://localhost:8000/login
atau
http://localhost:8000/selamatdatang
```

### Tujuan
Masuk ke aplikasi dengan credential user yang sudah terdaftar.

### Form Fields

| Field | Requirement | Catatan |
|-------|-------------|---------|
| Email | Required | Email terdaftar |
| Password | Required, Min 8 | Password dari registrasi |

### Validasi Client-Side (Real-time)

✅ **Email Field:**
- Tidak boleh kosong
- Format harus valid
- Domain @ganteng.com BLOCKED

✅ **Password Field:**
- Tidak boleh kosong
- Minimum 8 karakter

✅ **Button Submit:**
- Disabled sampai semua validation pass

### Validasi Server-Side

```php
- email: required, email format
- password: required, min 8 chars
- domain @ganteng.com: BLOCKED
- credentials harus match di database
```

### Success Flow

1. ✅ Email & password valid
2. ✅ User ditemukan di database
3. ✅ Password sesuai (bcrypt verification)
4. ✅ JWT token di-generate (30 menit expiry)
5. ✅ Session dimulai
6. ✅ Redirect ke dashboard
7. ✅ Can see user info & API token

### Error Scenarios

| Kondisi | Error Message |
|---------|---------------|
| Email kosong | "Email tidak boleh kosong" |
| Email invalid | "Email Anda Salah" |
| Email @ganteng.com | "username/password incorrect" |
| Email tidak terdaftar | "username/password incorrect" |
| Password salah | "username/password incorrect" |

**Note:** Error message sengaja generic untuk security (prevent user enumeration)

### JWT Token

- **Generated:** Automatically saat login sukses
- **Expiry:** 30 menit
- **Storage:** `personal_access_tokens` table
- **Usage:** Untuk API authentication (opsional)

---

## 📊 Dashboard

### Akses
```
http://localhost:8000/dashboard
```

### Proteksi
- **Auth Required:** Ya, hanya user yang login bisa akses
- **Redirect:** Jika akses tanpa login → redirect ke login page

### Konten

#### Navigation Bar
- **Logo & Title:** Sleepy Panda
- **User Greeting:** "Halo, [Nama User]"
- **Logout Button:** Red button to logout

#### User Information Section
- **Name:** Nama dari database
- **Email:** Email dari database
- **Registration Date:** Tanggal user terdaftar (created_at)
- **API Token:** 40-character token untuk API auth

#### Statistics Section (4 Cards)
1. **Feature 1:** Login System ✅
2. **Feature 2:** Registration System ✅
3. **Feature 3:** Forgot Password ✅
4. **Feature 4:** JWT Token ✅

#### Additional Info
- Checklist semua features yang sudah implemented
- Professional styling dengan gradient background

### Database Query
```php
Auth::user() // Get authenticated user data
```

### Logout Behavior
- Klik logout → delete all tokens
- Session destroyed
- Redirect ke login page

---

## 🔑 Forgot Password

### Flow Diagram
```
User Input Email
    ↓
Validasi Email (format, registered)
    ↓
Generate OTP (6 digit) + Reset Token (60 chars)
    ↓
Save token ke database
    ↓
Send Email dengan OTP & Link Reset
    ↓
Email Terkirim
    ↓
User Input OTP + Password Baru
    ↓
Validasi OTP & Token
    ↓
Update Password (bcrypt hash)
    ↓
Success → Redirect ke Login
    ↓
Login dengan Password Baru
```

### Step 1: Forgot Password Form

**URL:** `http://localhost:8000/forgot-password`

**Form:**
- Email input field
- Submit button

**Validasi:**
- Email tidak boleh kosong
- Email harus format valid
- Email harus terdaftar di database
- Domain @ganteng.com BLOCKED

**Success Response:**
```
"Link reset password dan OTP telah dikirim ke email Anda"
```

**Email Content:**
- From: noreply@sleepypanda.com
- Subject: "Reset Password - Sleepy Panda"
- Body: HTML template dengan:
  - Greeting: "Halo, [Nama User]!"
  - OTP: 6 digit number di styled box
  - Note: "Kode ini berlaku selama 15 menit"
  - Reset Link: Clickable button to reset form
  - Security Notes: Instruksi keamanan

### Step 2: Reset Password Form

**URL:** `http://localhost:8000/reset-password?token=XXX&email=YYY`

**Atau** klik reset link dari email

**Form Fields:**

| Field | Requirement | Catatan |
|-------|-------------|---------|
| OTP | 6 digit numeric | Dari email |
| Password | Min 8 chars | Password baru |
| Konfirmasi Password | Match | Harus sama |

**Validasi Client-Side:**
- OTP harus 6 digit
- OTP harus numeric only
- Password min 8 chars
- Password confirmation match
- Button disabled sampai semua valid

**Validasi Server-Side:**
```php
- token: exists & valid
- email: matches token
- otp: matches stored otp (from email)
- password: min 8 chars
- password_confirmation: matches password
```

**Database Update:**
```php
User::where('email', $email)
    ->update([
        'password' => Hash::make($newPassword),
        'reset_token' => null // Clear token
    ]);
```

### Success Flow

1. ✅ OTP matches
2. ✅ Token matches
3. ✅ Password valid
4. ✅ Database updated
5. ✅ Success message: "Password berhasil direset!"
6. ✅ Redirect ke login
7. ✅ User login dengan password baru

### Error Scenarios

| Kondisi | Error Message |
|---------|---------------|
| Email tidak dikirim | "Gagal mengirim email: [error detail]" |
| Invalid token | "Token tidak valid atau kadaluarsa" |
| OTP salah | "OTP tidak sesuai" |
| Password < 8 | "Password harus lebih dari 8 karakter" |
| Password tidak cocok | "Konfirmasi password tidak cocok" |

### Email Provider
- **Provider:** Gmail SMTP
- **Host:** smtp.gmail.com
- **Port:** 587
- **Encryption:** TLS

### OTP Details
- **Length:** 6 digits
- **Format:** 000000 - 999999
- **Validity:** 15 minutes (display only, not enforced in code)
- **Generation:** `random_int(0, 999999)` → padded to 6 digits

### Reset Token Details
- **Length:** 60 characters
- **Format:** Random alphanumeric string
- **Storage:** users.reset_token column
- **Validity:** Stored in DB until password reset

---

## 🚪 Logout

### Access
- Dashboard page → Click "Logout" button

### Action
1. Delete all API tokens dari database
2. Destroy user session
3. Regenerate session token (CSRF protection)
4. Redirect ke login page

### Database Changes
```php
$request->user()->tokens()->delete(); // Delete all tokens
Auth::logout(); // Logout session
$request->session()->invalidate(); // Invalidate session
$request->session()->regenerateToken(); // Regenerate CSRF token
```

### Result
- User tidak bisa akses dashboard tanpa login ulang
- Session berakhir
- All tokens deleted

---

## 🔒 Security Features

### 1. Password Hashing
```php
Hash::make($password) // bcrypt algorithm
```

### 2. CSRF Protection
```blade
@csrf // In all forms
```

### 3. Input Validation
- Server-side validation (required)
- Client-side validation (UX)

### 4. Email Verification
- Format validation
- Domain blocking (@ganteng.com)
- Database existence check

### 5. Token Management
- JWT tokens with 30-min expiry
- Auto-delete on logout
- Reset tokens cleared after use

### 6. Rate Limiting (Optional)
- Could be added to prevent brute force
- Not currently implemented

---

## 💾 Database Schema

### Users Table

| Column | Type | Notes |
|--------|------|-------|
| id | increments | Primary key |
| name | string(255) | User name |
| email | string(255) | Unique email |
| password | string(255) | Bcrypt hash |
| reset_token | string(255) | For password reset |
| created_at | timestamp | Registration time |
| updated_at | timestamp | Last update |

### Personal Access Tokens Table

| Column | Type | Notes |
|--------|------|-------|
| id | increments | Primary key |
| tokenable_id | bigint | User ID |
| name | string(255) | Token name |
| token | string(80) | Token hash |
| expires_at | timestamp | Token expiry |

---

## 🎨 UI/UX Features

### Eye Toggle Password
- ✅ Shows/hides password in real-time
- ✅ 👁️ icon for visibility
- ✅ Works on both password fields
- ✅ Smooth transition

### Form Validation Feedback
- ✅ Red error messages
- ✅ Disabled button until valid
- ✅ Real-time validation

### Responsive Design
- ✅ Bootstrap 5.3.2
- ✅ Mobile friendly
- ✅ Gradient background
- ✅ Professional styling

---

## 🚀 API Token Usage (Optional)

Jika ingin gunakan API endpoints:

### Generate Token (Auto, saat login)
```
Token stored di personal_access_tokens table
Expiry: 30 minutes
```

### Use Token in API Request
```bash
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://localhost:8000/api/user
```

### Token Refresh
- Logout → Login lagi untuk token baru
- Atau implement token refresh endpoint

---

## 📞 Feature Support

| Feature | Status | Notes |
|---------|--------|-------|
| Registration | ✅ | Full validation |
| Login | ✅ | JWT tokens |
| Dashboard | ✅ | Protected route |
| Forgot Password | ✅ | Email with OTP |
| Logout | ✅ | Token cleanup |
| Email Sending | ✅ | Gmail SMTP |
| Password Hashing | ✅ | Bcrypt |
| CSRF Protection | ✅ | Blade template |
| Input Validation | ✅ | Server + Client |
| Error Handling | ✅ | User friendly |

---

**Version:** 1.0  
**Last Updated:** 14 Januari 2026
