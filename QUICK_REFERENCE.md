# 🚀 Quick Reference - Sleepy Panda Setup & Usage

**Ringkas semua langkah penting dalam satu halaman.**

---

## ⚡ Setup Cepat (5 menit)

### 1️⃣ Clone/Pull Project
```powershell
cd c:\xampp\htdocs
git clone <url> Tugas-Alik
cd Tugas-Alik\tugasuas
```

### 2️⃣ Copy & Configure
```powershell
copy .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
DB_PORT=3307
DB_DATABASE=sleepypanda
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
```

### 3️⃣ Install & Migrate
```powershell
composer install
php artisan migrate
```

### 4️⃣ Gmail Setup
1. Enable 2FA: https://myaccount.google.com/security
2. Generate App Password: https://myaccount.google.com/apppasswords
3. Copy 16-char password ke `.env` `MAIL_PASSWORD`

### 5️⃣ Clear Cache & Run
```powershell
php artisan config:cache
php artisan serve
```

**Server ready:** http://localhost:8000

---

## 📍 Important URLs

| Page | URL | Auth Required |
|------|-----|----------------|
| Login | `/login` atau `/selamatdatang` | No |
| Register | `/register` | No |
| Forgot Password | `/forgot-password` | No |
| Reset Password | `/reset-password?token=X&email=Y` | No |
| Dashboard | `/dashboard` | **Yes** |

---

## ✅ Test Checklist

```
[ ] Registration form works
[ ] Email unique validation works
[ ] Domain @ganteng.com blocked
[ ] Login successful
[ ] Dashboard protected
[ ] Forgot password form shows
[ ] Email received in Gmail (5-10 sec)
[ ] OTP copied dari email
[ ] Reset password successful
[ ] Login dengan password baru works
[ ] Logout removes token
```

---

## 🔑 Key Database Info

**Database:** `sleepypanda`  
**Port:** 3307 (atau check di XAMPP)  
**Username:** root  
**Password:** (kosong)

**Tables:**
- `users` - User account data
- `personal_access_tokens` - JWT tokens
- `migrations` - Migration tracking

---

## 📧 Gmail SMTP Info

```
Host: smtp.gmail.com
Port: 587
Encryption: TLS
Username: your-email@gmail.com
Password: 16-char App Password
```

**How to Get App Password:**
1. 2FA must be active
2. Go to: https://myaccount.google.com/apppasswords
3. Select: Mail + Other device
4. Copy 16 chars (remove spaces)
5. Paste to `.env` MAIL_PASSWORD

---

## 🐛 Common Issues & Fixes

### Email tidak terkirim
```powershell
php artisan config:cache
php artisan config:clear
```
Check: .env MAIL credentials benar?

### Port 8000 sudah digunakan
```powershell
php artisan serve --port=8001
```

### Database connection error
```powershell
# Cek MySQL running di XAMPP
# Cek port di .env (3306 atau 3307?)
# Run migration ulang
php artisan migrate
```

### Lupa App Password
1. Go to https://myaccount.google.com/apppasswords
2. Delete old "Sleepy Panda Laravel"
3. Generate new one
4. Update `.env`

---

## 🔒 Important Security Notes

1. **Jangan commit .env** - sudah di .gitignore
2. **Jangan share App Password** - seperti password biasa
3. **Keep 2FA active** - untuk account protection
4. **Domain blocking** - @ganteng.com tidak boleh register

---

## 📚 Full Documentation Files

| File | Purpose |
|------|---------|
| `GETTING_STARTED.md` | Step-by-step setup lengkap |
| `GMAIL_SMTP_SETUP.md` | Detail Gmail konfigurasi |
| `FEATURE_DOCUMENTATION.md` | Fitur & cara pakai |
| `PROJECT_RECAP.md` | Project overview |
| `.env.example` | Template environment |

---

## 🎯 Feature Summary

✅ **Registration** - Validasi email, password, unique check  
✅ **Login** - JWT token, 30 min expiry  
✅ **Dashboard** - Protected, user info display  
✅ **Forgot Password** - OTP via email  
✅ **Reset Password** - Token verification  
✅ **Logout** - Token cleanup  
✅ **Security** - Bcrypt hashing, CSRF protection  
✅ **Email** - Gmail SMTP integration  

---

## 🚀 Quick Commands

```powershell
# Development
php artisan serve              # Start dev server
php artisan tinker             # Interactive shell

# Configuration
php artisan config:clear       # Clear config cache
php artisan config:cache       # Rebuild config

# Database
php artisan migrate            # Run migrations
php artisan migrate:fresh      # Reset DB

# Useful
php artisan route:list         # List all routes
php artisan make:migration     # Create migration
php artisan make:controller    # Create controller
```

---

## 📞 When Stuck

1. **Check logs:** `storage/logs/laravel.log`
2. **Enable debug:** `APP_DEBUG=true` di .env
3. **Clear caches:** `php artisan cache:clear`
4. **Read docs:** `GETTING_STARTED.md` atau `GMAIL_SMTP_SETUP.md`
5. **Google error message** - biasanya ada di StackOverflow

---

## ✨ That's It!

**Sleepy Panda siap digunakan! 🐼**

Untuk detail lebih, baca file dokumentasi lengkapnya.

---

**Version:** 1.0  
**Updated:** 14 Januari 2026
