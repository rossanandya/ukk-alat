# 📋 SETUP LENGKAP - Sistem Peminjaman Alat

## ✅ Checklist Setup

### 1️⃣ **PHP Server Setup**

Pastikan PHP Server sudah running di `http://localhost`

**Windows (XAMPP/WAMP):**

```bash
# Start XAMPP Control Panel
# Klik "Start" untuk Apache dan MySQL
```

**Linux/Mac (Built-in PHP):**

```bash
# Di folder project
php -S localhost:8000

# Atau buat di htdocs/www folder
```

### 2️⃣ **Database Import**

**Step 1: Buka MySQL Command Line**

```bash
mysql -u root -p
```

**Step 2: Run SQL File**

```sql
-- Jika sudah di MySQL prompt:
source database/database_peminjaman_alat.sql;

-- Atau dari command line:
mysql -u root -p peminjaman_alat < database/database_peminjaman_alat.sql
```

**Step 3: Verify Database**

```sql
USE peminjaman_alat;
SHOW TABLES;
SELECT COUNT(*) FROM alat;  -- Harus return 12
SELECT COUNT(*) FROM user;  -- Harus return 6
```

### 3️⃣ **Update Database Config**

Edit file: `api/config.php`

```php
// Line 8-11
define('DB_HOST', 'localhost');    // Default ok
define('DB_USER', 'root');         // Sesuaikan jika beda
define('DB_PASS', '');             // Sesuaikan password
define('DB_NAME', 'peminjaman_alat'); // Default ok
```

### 4️⃣ **File Structure Check**

Pastikan struktur folder seperti ini:

```
ukk-alat/
├── api/
│   ├── config.php ✓
│   ├── auth.php ✓
│   ├── jurusan.php ✓
│   ├── kategori.php ✓
│   ├── alat.php ✓
│   └── peminjaman.php ✓
├── js/
│   ├── api-helper.js ✓
│   ├── app.js ✓
│   ├── admin-functions.js ✓
│   ├── user-functions.js ✓
│   └── petugas-functions.js ✓
├── database/
│   └── database_peminjaman_alat.sql ✓
├── login.html ✓
├── admin-new.html ✓
├── user-new.html ✓
├── petugas-new.html ✓
├── debug.html ✓
└── vendor/ (already exists)
```

### 5️⃣ **Test Login**

Buka: `http://localhost/ukk-alat/debug.html`

Ini akan test:

- ✓ API Server Status
- ✓ Database Connection
- ✓ Login Function
- ✓ File Existence

### 6️⃣ **Credentials untuk Test**

| Role    | Email                | Password   |
| ------- | -------------------- | ---------- |
| Admin   | admin@smkn8.sch.id   | admin123   |
| Petugas | petugas@smkn8.sch.id | petugas123 |
| Siswa   | siswa1@smkn8.sch.id  | siswa123   |

---

## 🐛 Troubleshooting

### Problem: "Login button tidak bisa diklik"

**Solution:**

1. Buka F12 → Console
2. Lihat apakah ada error
3. Check apakah `api-helper.js` load dengan benar
4. Pastikan fetch API tersedia (modern browser)

### Problem: "API Error"

**Solution:**

```
1. Check MySQL sudah running
   - XAMPP: Start MySQL
   - Command line: mysql -u root -p

2. Check database sudah di-import
   - mysql -u root -p peminjaman_alat
   - SHOW TABLES;

3. Check file permissions (Linux/Mac)
   - chmod -R 755 api/
```

### Problem: "CORS Error"

**Solution:**

- Ini normal untuk localhost
- Jika di server, tambah header di config.php:

```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
```

### Problem: "Database Connection Failed"

**Solution:**

Check di `api/config.php`:

```php
// Test koneksi manual
$conn = new mysqli('localhost', 'root', '', 'peminjaman_alat');
if ($conn->connect_error) {
    echo "Error: " . $conn->connect_error;
}
```

### Problem: "White Screen / No Error"

**Solution:**

1. Enable error reporting di `api/config.php`:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

2. Check PHP error log
3. Verify PHP version >= 7.0

---

## 🚀 Quick Start Commands

**All-in-one setup (Windows XAMPP):**

```bash
# 1. Copy database file ke MySQL
mysql -u root -p < database/database_peminjaman_alat.sql

# 2. Open browser
http://localhost/ukk-alat/login.html

# 3. Login
admin@smkn8.sch.id / admin123
```

**Test Database:**

```bash
mysql -u root -p
USE peminjaman_alat;
SELECT * FROM alat LIMIT 5;
SELECT * FROM user;
```

**Check API manually:**

```bash
curl -X POST http://localhost/ukk-alat/api/jurusan.php?action=list
```

---

## 📞 Common Issues

| Error               | Cause                | Fix                          |
| ------------------- | -------------------- | ---------------------------- |
| "Unauthorized"      | Session tidak active | Reload page, clear cookie    |
| "Connection failed" | MySQL tidak running  | Start MySQL service          |
| "No data"           | Database kosong      | Run database import          |
| "404"               | File tidak ada       | Check file path/permissions  |
| "CORS Error"        | API blocking         | Normal for localhost, ignore |

---

## ✅ Success Indicators

✓ Bisa akses `http://localhost/ukk-alat/login.html`
✓ Username/password textbox bisa diklik
✓ Login button responsif
✓ Tidak ada error di F12 Console
✓ Database sudah punya 12 alat + 6 user
✓ Redirect ke dashboard setelah login

---

## 📊 Next Steps

1. **Login as Admin:**
   - email: admin@smkn8.sch.id
   - password: admin123

2. **Explore Features:**
   - Dashboard: Lihat statistik
   - Manajemen Alat: Add/Edit/Delete alat
   - Persetujuan: Approve peminjaman dari siswa

3. **Test as Siswa:**
   - email: siswa1@smkn8.sch.id
   - password: siswa123
   - Pinjam alat → Tunggu approval dari admin

---

## 🔐 Security Notes

- Password di-hash dengan MD5 (tidak aman untuk production)
- Untuk production, gunakan bcrypt atau password_hash()
- Update DB_PASS jangan kosong
- Tambah HTTPS
- Implement proper CSRF protection

---

**Last Updated:** 27 January 2026
**Status:** ✅ Ready for Testing
