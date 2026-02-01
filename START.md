# 🚀 QUICK START GUIDE

## LANGKAH 1: Setup Database (WAJIB DILAKUKAN DULU!)

Buka di browser:

```
http://localhost/ukk-alat/SETUP.html
```

Klik **Start Setup** - Tunggu sampai semua langkah hijau (completed)

## LANGKAH 2: Login

Setelah setup selesai, buka:

```
http://localhost/ukk-alat/LOGIN_FINAL.html
```

Gunakan salah satu credential berikut:

- **Admin:** admin@alat.com / password
- **Petugas:** petugas@alat.com / password
- **Siswa:** siswa1@alat.com / password

## LANGKAH 3: Dashboard

Setelah login berhasil, anda akan diarahkan ke dashboard sesuai role anda.

---

## 🔍 Jika Ada Masalah?

### Test API Connection:

```
http://localhost/ukk-alat/TEST_SYSTEM.html
```

Halaman ini akan:

- ✓ Test database connection
- ✓ Test login endpoint
- ✓ Show sample users

### Debug Login:

Buka Browser Console (F12 atau Ctrl+Shift+I)

- Lihat Network tab untuk melihat request/response
- Lihat Console tab untuk error messages

---

## 📁 File-File Penting

| File             | Fungsi                  | URL               |
| ---------------- | ----------------------- | ----------------- |
| SETUP.html       | Setup database otomatis | /SETUP.html       |
| LOGIN_FINAL.html | Login page              | /LOGIN_FINAL.html |
| TEST_SYSTEM.html | Test API & database     | /TEST_SYSTEM.html |
| api/auth.php     | Login API endpoint      | /api/auth.php     |
| api/test.php     | API diagnostics         | /api/test.php     |
| api/config.php   | Database config         | /api/config.php   |

---

## 🎯 Checklist Sebelum Login

- [ ] Apache/XAMPP Running? (Pastikan bisa akses localhost)
- [ ] MySQL Running? (Check XAMPP Control Panel)
- [ ] Database sudah di-import? (Klik Start Setup di SETUP.html)
- [ ] Browser console tidak ada error? (Buka F12)
- [ ] Bisa akses http://localhost/ukk-alat/ ?

---

## 📞 Troubleshooting

### "Cannot connect to database"

- Pastikan MySQL running di XAMPP
- Check `api/config.php` - DB_HOST, DB_USER, DB_PASS

### "Login failed"

- Cek api/test.php untuk lihat user list
- Pastikan email dan password benar
- Check Browser Console (F12) untuk error

### "Page not found"

- Pastikan file di folder: `C:\xampp\htdocs\ukk-alat\`
- Akses dengan URL: `http://localhost/ukk-alat/`

---

## 📝 File Structure

```
ukk-alat/
├── SETUP.html              ← START HERE
├── LOGIN_FINAL.html        ← Login page
├── TEST_SYSTEM.html        ← Test page
├── admin-new.html          ← Admin dashboard
├── petugas-new.html        ← Petugas dashboard
├── user-new.html           ← Siswa dashboard
├── api/
│   ├── auth.php            ← Login endpoint
│   ├── config.php          ← Database config
│   ├── test.php            ← API test
│   ├── import-db.php       ← Database importer
│   ├── alat.php
│   ├── peminjaman.php
│   ├── jurusan.php
│   └── kategori.php
├── database/
│   └── database_peminjaman_alat.sql
├── vendor/                 ← Bootstrap, jQuery, etc
├── css/
├── js/
└── scss/
```

---

**IMPORTANT:** Jangan skip SETUP.html - itu sangat penting untuk membuat database!
