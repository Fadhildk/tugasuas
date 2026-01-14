# 📋 DOKUMENTASI PROYEK - SLEEPY PANDA

## 1. INFORMASI PROYEK

### A. Judul Proyek
**Sleepy Panda - Sleep Analysis Platform**

### B. Ringkasan Proyek
Sleepy Panda adalah aplikasi web modern yang dirancang untuk membantu pengguna menganalisis dan memantau pola tidur mereka. Platform ini menyediakan fitur autentikasi yang aman, manajemen akun, dan dashboard untuk visualisasi data tidur pengguna.

**Fitur Utama:**
- 🔐 Sistem Login/Registrasi dengan validasi ketat
- 🔑 OAuth2 & JWT Authentication (Laravel Passport)
- 📧 Forgot Password dengan SMTP Email
- 👨‍💼 Admin Dashboard untuk analisis tidur
- 🛡️ Password hashing dengan algoritma secure
- 📊 Database terstruktur untuk menyimpan data user

### C. Arsitektur Proyek
**Tipe Arsitektur: MONOLITIK**

- **Penjelasan:** Seluruh aplikasi (authentication, business logic, dan presentation) berjalan dalam satu aplikasi Laravel tunggal.
- **Keunggulan:** Lebih mudah dikembangkan untuk skala kecil-menengah, deployment sederhana
- **Stack:** Laravel 10 + MySQL + Passport OAuth2

**Komponen Utama:**
```
┌─────────────────────────────────────────┐
│         SLEEPY PANDA APPLICATION        │
├─────────────────────────────────────────┤
│  ┌──────────────────────────────────┐  │
│  │     PRESENTATION LAYER           │  │
│  │  (Views: Login, Register, etc)   │  │
│  └──────────────────────────────────┘  │
│  ┌──────────────────────────────────┐  │
│  │    BUSINESS LOGIC LAYER          │  │
│  │  (Controllers, Services)         │  │
│  └──────────────────────────────────┘  │
│  ┌──────────────────────────────────┐  │
│  │     DATA ACCESS LAYER            │  │
│  │  (Models, Database)              │  │
│  └──────────────────────────────────┘  │
└─────────────────────────────────────────┘
```

### D. Peran dalam Proyek
**Posisi: Full Stack Developer / Project Owner**

- Menganalisis requirement tugas
- Merancang dan mengimplementasikan database schema
- Mengembangkan fitur authentication dengan validasi ketat
- Membuat backend API & frontend interface
- Testing dan debugging
- Deployment & maintenance

---

## 2. SPESIFIKASI TEKNIS

### Technology Stack
| Komponen | Technology |
|----------|-----------|
| Backend Framework | Laravel 10 |
| Database | MySQL |
| Authentication | Laravel Passport (OAuth2 & JWT) |
| Frontend | Blade Templates + Bootstrap 5 |
| Server | Apache (XAMPP) |
| PHP Version | ^8.1 |

### Database
- **Nama Database:** `sleepypanda`
- **Charset:** utf8mb4
- **Collation:** utf8mb4_general_ci

### Key Features Implementation Timeline
1. ✅ Setup database & migrations
2. ✅ Laravel Passport OAuth2 & JWT
3. 🔄 Login validation (step 2)
4. 🔄 Registration validation (step 2)
5. 🔄 Forgot password with SMTP (step 2)
6. 🔄 Admin dashboard (step 2)

---

## 3. KETENTUAN TASK

### A. LOGIN VALIDATION
1. Username & password tidak boleh kosong
2. Username harus format email valid (minimal @domain.com)
3. Domain tidak boleh `@ganteng.com`
4. Password minimal 8 karakter
5. Jika lupa password → redirect ke forgot password page
6. Error message: "username/password incorrect"

### B. REGISTRATION VALIDATION
1. Username & password tidak boleh kosong
2. Email harus format valid
3. Domain tidak boleh `@ganteng.com`
4. Password minimal 8 karakter
5. Password confirmation harus match
6. Tombol daftar disabled sampai semua validasi terpenuhi
7. Password disimpan dengan hashing (hashed_password column)

### C. FORGOT PASSWORD
1. Input email untuk reset password
2. Generate OTP & send via SMTP
3. Validasi email tidak boleh kosong
4. Validasi format email
5. Send reset link & OTP to registered email

### D. DATABASE REQUIREMENTS
1. Database: `sleepypanda`
2. Tabel: `users` dengan kolom:
   - `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `email` (VARCHAR 255, UNIQUE)
   - `hashed_password` (VARCHAR 255)
   - `created_at` (TIMESTAMP)
   - `reset_token` (VARCHAR 255, nullable)
3. Authentication: OAuth2 dengan Passport
4. JWT: Hash 256, access token expire 30 minutes

---

## 4. PROGRESS TRACKING

**Tanggal Dimulai:** 14 Januari 2026

| No | Task | Status | Tanggal |
|---|------|--------|---------|
| 1 | Database & Passport Setup | 🔄 In Progress | - |
| 2 | Login Validation | ⏳ Pending | - |
| 3 | Registration Validation | ⏳ Pending | - |
| 4 | Forgot Password | ⏳ Pending | - |
| 5 | Admin Dashboard | ⏳ Pending | - |
| 6 | Testing & Documentation | ⏳ Pending | - |

---

**Last Updated:** 14 Januari 2026
**Status:** On Development
