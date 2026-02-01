# QUICK START - Sistem Peminjaman Alat

## 🚀 MULAI DARI SINI

### Step 1: Buka Halaman Utama

```
http://localhost/ukk-alat/INDEX_START.html
```

### Step 2: Klik "START SETUP"

- Tunggu sampai semua step HIJAU
- Ini membuat database dan import data

### Step 3: Login

Email: `admin@alat.com`
Password: `password`

Atau gunakan:

- Petugas: `petugas@alat.com` / `password`
- Siswa: `siswa1@alat.com` / `password`

---

## ⚙️ Jika Ada Masalah

### Test Sistem

```
http://localhost/ukk-alat/QUICKTEST.html
```

atau

```
http://localhost/ukk-alat/STATUS.html
```

### Database Connection Error?

1. Buka XAMPP Control Panel
2. Klik START untuk MySQL
3. Tunggu "Running" status
4. Coba lagi

### Login Tidak Berfungsi?

1. Buka F12 (Browser Console)
2. Lihat Console tab untuk error messages
3. Buka http://localhost/phpmyadmin
4. Check tabel "user" - ada data?

---

## 📁 Halaman Penting

| Halaman | URL              | Fungsi                  |
| ------- | ---------------- | ----------------------- |
| Welcome | INDEX_START.html | Halaman awal            |
| Setup   | SETUP.html       | Setup database otomatis |
| Login   | LOGIN_FINAL.html | Login page              |
| Test    | QUICKTEST.html   | Test API & login        |
| Status  | STATUS.html      | Check database status   |

---

## 🎯 LANGKAH MUDAH

```
1. Buka XAMPP Control Panel
   ↓ Start Apache & MySQL
   ↓
2. Akses: http://localhost/ukk-alat/INDEX_START.html
   ↓ Klik "START SETUP"
   ↓
3. Tunggu semua HIJAU
   ↓ Klik "Go to Login"
   ↓
4. Login dengan admin@alat.com / password
   ↓
5. Selamat! ✓
```

---

## 💡 Tips

- Jangan ubah database settings (di api/config.php)
- Gunakan exact email & password (case-sensitive)
- Clear browser cache jika ada masalah (Ctrl+Shift+Del)
- Buka Browser Console (F12) untuk debug

---

**NEXT:** Buka http://localhost/ukk-alat/INDEX_START.html
