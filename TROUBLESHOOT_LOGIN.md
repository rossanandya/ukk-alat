# 🔧 TROUBLESHOOT LOGIN - Quick Guide

## 🚨 Jika Login Belum Bisa Diklik

### ✅ Step 1: Pastikan PHP Server Running

**Windows (XAMPP):**

1. Buka XAMPP Control Panel
2. Klik tombol "Start" di Apache dan MySQL
3. Tunggu sampai berwarna hijau

**Test di browser:**

```
http://localhost/
```

Jika bisa akses halaman XAMPP, PHP server OK ✓

**Linux/Mac:**

```bash
php -S localhost:8000
```

---

### ✅ Step 2: Check File-File Ada

Buka: `http://localhost/ukk-alat/test-api.php`

Lihat apakah semua file ini ada (✓):

- ✓ api/config.php
- ✓ api/auth.php
- ✓ api/jurusan.php
- ✓ api/kategori.php
- ✓ api/alat.php
- ✓ api/peminjaman.php
- ✓ js/api-helper.js
- ✓ js/app.js

Jika ada yang tidak ada (✗), copy dari project folder

---

### ✅ Step 3: Check Database Connection

**Di test-api.php, lihat bagian "Database Connection Test"**

**Jika error:**

**A. MySQL Server Tidak Running**

- Windows (XAMPP): Klik Start MySQL
- Command line: `mysql -u root -p`

**B. Database Belum Di-import**

```bash
# Pastikan Anda di folder ukk-alat/
mysql -u root -p < database/database_peminjaman_alat.sql

# Verify
mysql -u root -p
USE peminjaman_alat;
SHOW TABLES;
SELECT COUNT(*) FROM alat;  # Harus 12
SELECT COUNT(*) FROM user;  # Harus 6
```

**C. Kredensial Salah**

Edit `api/config.php`:

```php
define('DB_USER', 'root');      // Username MySQL Anda
define('DB_PASS', '');          // Password MySQL Anda (kosong jika tidak ada)
```

---

### ✅ Step 4: Test Login Button

**Method A - Test Page:**

```
http://localhost/ukk-alat/test-login.html
```

1. Halaman akan auto-fill "Admin" credentials
2. Klik "Test Login"
3. Lihat Response di output
4. Jika success, copy response ke console

**Method B - Browser Console (F12):**

1. Buka: `http://localhost/ukk-alat/login.html`
2. Tekan F12 → Console
3. Copy-paste ini:

```javascript
// Test API connection
fetch("api/auth.php?action=list", { method: "POST" })
  .then((r) => r.json())
  .then((d) => console.log("Response:", d))
  .catch((e) => console.error("Error:", e));

// Test login
apiLogin("admin@smkn8.sch.id", "admin123").then((d) => console.log("Login result:", d));
```

4. Tekan Enter dan lihat output di console

---

### ✅ Step 5: Fix Login Button

Jika button tidak responsif:

**A. Clear Browser Cache**

- Tekan Ctrl+Shift+Delete
- Bersihkan cache/cookies
- Refresh halaman

**B. Check F12 Console Error**

- Buka F12 → Console
- Lihat ada error merah tidak
- Screenshot error untuk debug

**C. Update login.html**

Saya sudah update login.html dengan debug logging. Cek apakah ini membantu:

```
http://localhost/ukk-alat/login.html
```

Buka F12 → Console → ketik credentials → klik Login

Lihat logs di console.

---

## 🧪 Testing Workflow

### Test 1: Database Connected?

```bash
http://localhost/ukk-alat/test-api.php
# Lihat "Database Connection Test" section
# Harus ada tabel: jurusan, kategori_alat, alat, user, peminjaman
```

### Test 2: API Endpoint Working?

```bash
http://localhost/ukk-alat/test-login.html
# Klik "Test Jurusan" button
# Harus return array jurusan
```

### Test 3: Login API Working?

```bash
http://localhost/ukk-alat/test-login.html
# Auto-fill admin credentials
# Klik "Test Login"
# Harus return user data + token
```

### Test 4: Login HTML Working?

```bash
http://localhost/ukk-alat/login.html
# F12 Console open
# Isi email dan password
# Klik Login button
# Lihat logs di console
```

---

## 🐛 Common Errors & Solutions

| Error                      | Cause                          | Solution                             |
| -------------------------- | ------------------------------ | ------------------------------------ |
| "Cannot POST api/auth.php" | File tidak ada atau path salah | Check file ada di api/ folder        |
| "Connection refused"       | MySQL not running              | Start MySQL service                  |
| "Unknown database"         | Database belum di-import       | Run SQL import script                |
| "Access denied"            | Wrong credentials              | Update DB_USER/DB_PASS di config.php |
| "CORS error"               | Browser blocking request       | Normal for localhost, ignore         |
| "Unauthorized"             | Session issue                  | Clear cookies, reload page           |
| Button tidak response      | JavaScript error               | Open F12 Console cek error           |

---

## 📝 Debug Checklist

- [ ] PHP Server running (bisa akses localhost)
- [ ] MySQL Server running (bisa login ke mysql)
- [ ] Database imported (12 alat + 6 user ada)
- [ ] File-file ada (check test-api.php)
- [ ] Database credentials correct (check config.php)
- [ ] test-api.php semua ✓ (no errors)
- [ ] test-login.html bisa login (F12 Console OK)
- [ ] login.html button responsif

Jika semua ✓, maka sistem siap pakai!

---

## 🎯 Next Step (Jika Semua OK)

1. **Buka login.html**

   ```
   http://localhost/ukk-alat/login.html
   ```

2. **Login as Admin**
   - Email: `admin@smkn8.sch.id`
   - Password: `admin123`

3. **Explore Dashboard**
   - Dashboard: Lihat stats
   - Manajemen Alat: CRUD operations
   - Persetujuan: Approve peminjaman

---

## 💬 Support Info

Jika ada error, include screenshot dari:

1. Browser URL bar
2. F12 Console (semua error messages)
3. Output dari test-api.php
4. Output dari test-login.html

Dengan informasi ini, saya bisa debug lebih detail!

---

**Last Updated:** 27 January 2026
