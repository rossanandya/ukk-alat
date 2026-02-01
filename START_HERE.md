# 🚀 QUICK START GUIDE

## ⚡ Langkah 1-2-3 Cepat

### 1️⃣ **Pastikan Apache & MySQL Sudah Running**

**Windows XAMPP:**

- Buka: `C:\xampp\xampp-control-panel.exe`
- Klik START di Apache
- Klik START di MySQL
- Tunggu sampai hijau

**Verify:** Buka browser → `http://localhost/`
Jika bisa akses halaman XAMPP, OK ✓

---

### 2️⃣ **Import Database**

**Buka Command Prompt/Terminal:**

```bash
cd C:\ukk-alat

# Import database
mysql -u root -p < database/database_peminjaman_alat.sql

# Jika diminta password MySQL, tekan Enter saja (biasanya kosong di XAMPP)
```

**Verify database:**

```bash
mysql -u root -p peminjaman_alat -e "SELECT COUNT(*) FROM alat;"
# Harus output: 12
```

---

### 3️⃣ **Buka Login & Test**

**Di browser:**

```
http://localhost/ukk-alat/login.html
```

**Credentials:**

- Email: `admin@smkn8.sch.id`
- Password: `admin123`

**Klik Login → Harus berhasil masuk ke dashboard**

---

## ✅ Jika Ada Masalah

### Problem A: "Login button tidak bisa diklik"

**Solusi:**

1. Tekan F12 di browser (buka Developer Tools)
2. Klik tab "Console"
3. Lihat ada error merah tidak
4. Screenshot error dan kirim

**Atau buka halaman test:**

```
http://localhost/ukk-alat/test-api.php
```

Lihat apakah ada ✓ atau ✗ di setiap test

---

### Problem B: "Database error"

**Jika MySQL tidak jalan:**

```bash
# XAMPP - klik START MySQL di control panel
# Atau manual di command line:
mysql -u root -p
```

**Jika database belum ada:**

```bash
mysql -u root -p < database/database_peminjaman_alat.sql
```

---

### Problem C: "Error di console"

**Common errors:**

```
Error: Cannot POST api/auth.php
→ PHP server not running, atau file tidak ada

Error: Connection refused
→ MySQL not running

Error: Unknown database
→ Database belum di-import

Error: CORS / Same-origin
→ Normal untuk localhost, abaikan
```

---

## 🧪 Test Login Manual (F12 Console)

Jika button tidak bisa, buka F12 → Console dan ketik:

```javascript
// Test 1: Cek API connection
fetch("api/auth.php?action=list", { method: "POST" })
  .then((r) => r.json())
  .then((d) => console.log("API OK:", d))
  .catch((e) => console.error("API Error:", e));

// Test 2: Cek login function
apiLogin("admin@smkn8.sch.id", "admin123")
  .then((d) => console.log("Login result:", d))
  .catch((e) => console.error("Login error:", e));
```

Tekan Enter dan lihat output di console.

---

## 📋 Checklist

- [ ] Apache running (localhost accessible)
- [ ] MySQL running (mysql -u root -p works)
- [ ] Database imported (12 alat ada)
- [ ] Bisa buka login.html
- [ ] Email textbox ada
- [ ] Password textbox ada
- [ ] Login button bisa diklik
- [ ] Tidak ada error di F12 Console
- [ ] Login berhasil, redirect ke dashboard

Semua ✓ = Sistem siap digunakan!

---

## 🎯 Setelah Login Berhasil

### As Admin:

1. Dashboard - Lihat statistik
2. Manajemen Alat - Add/Edit/Delete alat
3. Persetujuan - Approve peminjaman dari siswa

### As Siswa:

1. Dashboard - Lihat info peminjaman
2. Pinjam Alat - Select alat, submit form
3. Riwayat - Lihat status peminjaman

### As Petugas:

1. Dashboard - Lihat statistik
2. Cek Kepemilikan - Filter alat per jurusan
3. Kelola Stok - Update stok alat

---

## 📞 Jika Tetap Error

**Screenshot:**

1. Login page tampilan
2. F12 Console (buka F12, klik Console tab)
3. test-api.php output (buka browser ke test-api.php)

Dengan screenshot ini, saya bisa debug lebih detail!

---

**🎉 Selamat! Sistem sudah siap digunakan!**
