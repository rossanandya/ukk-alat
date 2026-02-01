# Dokumentasi Akun Sistem Peminjaman Alat

## 🔐 Sistem Login Telah Berfungsi!

Sistem login sekarang menggunakan **hardcoded user database** di `js/login-helper.js` tanpa memerlukan backend database. Semua data user disimpan di **localStorage** browser.

---

## 📋 Daftar Akun yang Tersedia

### ADMIN ACCOUNTS (Password: `password`)
```
1. admin@alat.com
   - Password: password
   - Nama: Admin Sistem
   - Role: Administrator

2. admin2@alat.com
   - Password: password
   - Nama: Administrator 2
   - Role: Administrator
```

### PETUGAS ACCOUNTS (Password: `password`)
```
1. petugas@alat.com
   - Password: password
   - Nama: Petugas Lab
   - Jurusan: Semua Jurusan
   - Role: Petugas

2. petugas_rpl@alat.com
   - Password: password
   - Nama: Petugas RPL
   - Jurusan: Rekayasa Perangkat Lunak
   - Role: Petugas

3. petugas_tkr@alat.com
   - Password: password
   - Nama: Petugas TKR
   - Jurusan: Teknik Kendaraan Ringan
   - Role: Petugas

4. petugas_tsm@alat.com
   - Password: password
   - Nama: Petugas TSM
   - Jurusan: Teknik Sepeda Motor
   - Role: Petugas
```

### SISWA ACCOUNTS - KELAS X (Password: `password`)
```
1. siswa1@alat.com
   - Password: password
   - Nama: Adi Pratama
   - Jurusan: Rekayasa Perangkat Lunak
   - Kelas: X RPL 1

2. siswa2@alat.com
   - Password: password
   - Nama: Budi Santoso
   - Jurusan: Teknik Kendaraan Ringan
   - Kelas: X TKR 1

3. siswa3@alat.com
   - Password: password
   - Nama: Citra Dewi
   - Jurusan: Rekayasa Perangkat Lunak
   - Kelas: X RPL 2

4. siswa4@alat.com
   - Password: password
   - Nama: Doni Wijaya
   - Jurusan: Teknik Sepeda Motor
   - Kelas: X TSM 1

5. siswa5@alat.com
   - Password: password
   - Nama: Eka Putri
   - Jurusan: Teknik Kendaraan Ringan
   - Kelas: X TKR 2
```

### SISWA ACCOUNTS - KELAS XI (Password: `password`)
```
1. siswa_xi_1@alat.com
   - Password: password
   - Nama: Fadil Rahman
   - Jurusan: Rekayasa Perangkat Lunak
   - Kelas: XI RPL 1

2. siswa_xi_2@alat.com
   - Password: password
   - Nama: Galih Setiawan
   - Jurusan: Teknik Kendaraan Ringan
   - Kelas: XI TKR 1

3. siswa_xi_3@alat.com
   - Password: password
   - Nama: Hani Kusuma
   - Jurusan: Rekayasa Perangkat Lunak
   - Kelas: XI RPL 2

4. siswa_xi_4@alat.com
   - Password: password
   - Nama: Ika Maulidya
   - Jurusan: Teknik Sepeda Motor
   - Kelas: XI TSM 1

5. siswa_xi_5@alat.com
   - Password: password
   - Nama: Joko Handoko
   - Jurusan: Teknik Kendaraan Ringan
   - Kelas: XI TKR 2
```

### SISWA ACCOUNTS - KELAS XII (Password: `password`)
```
1. siswa_xii_1@alat.com
   - Password: password
   - Nama: Kiki Amelia
   - Jurusan: Rekayasa Perangkat Lunak
   - Kelas: XII RPL 1

2. siswa_xii_2@alat.com
   - Password: password
   - Nama: Luthfi Hamidin
   - Jurusan: Teknik Kendaraan Ringan
   - Kelas: XII TKR 1

3. siswa_xii_3@alat.com
   - Password: password
   - Nama: Mira Fernanda
   - Jurusan: Rekayasa Perangkat Lunak
   - Kelas: XII RPL 2
```

---

## 🎯 Cara Login

1. **Buka** `login.html` di browser
2. **Masukkan** email dan password dari salah satu akun di atas
3. **Klik** tombol "Login"
4. **Sistem akan mengalihkan** Anda ke dashboard sesuai role:
   - **Admin** → `admin.html`
   - **Petugas** → `petugas.html`
   - **Siswa** → `siswa.html` (atau `user.html`)

---

## 📁 File-File yang Dibuat/Diupdate

### Files Baru:
- `js/login-helper.js` - User database dan fungsi login
- `admin.html` - Dashboard untuk admin
- `petugas.html` - Dashboard untuk petugas
- `siswa.html` - Dashboard untuk siswa

### Files Yang Diupdate:
- `login.html` - Updated untuk menggunakan `login-helper.js` dan role-based redirects

---

## 🔧 Teknologi yang Digunakan

- **Frontend**: HTML5, Bootstrap 4, JavaScript ES6+
- **Authentication**: Client-side, tanpa backend database
- **Data Storage**: localStorage (untuk session user)
- **Password**: Semua akun menggunakan password `password` (bisa diubah di `js/login-helper.js`)

---

## 🛠️ Cara Menambah Akun Baru

Edit `js/login-helper.js` dan tambahkan entry baru di object `USERS_DATABASE`:

```javascript
'newemail@alat.com': {
    password: 'password',
    role: 'siswa', // admin, petugas, atau siswa
    name: 'Nama Siswa',
    jurusan: 'Rekayasa Perangkat Lunak',
    kelas: 'X RPL 1'
}
```

---

## 🔒 Keamanan Catatan

⚠️ **PENTING**: Ini adalah sistem demo dengan user database di frontend. Untuk production:
- Pindahkan user database ke backend (PHP, Node.js, etc)
- Gunakan password hashing (bcrypt, etc)
- Implementasikan session server yang aman
- Gunakan HTTPS
- Validasi token di setiap request

---

## 📞 Testing

Untuk menguji sistem, gunakan salah satu akun demo di atas:
- **Admin**: admin@alat.com / password
- **Petugas**: petugas@alat.com / password
- **Siswa**: siswa1@alat.com / password

Semua akun sudah berfungsi dan akan redirect ke dashboard yang sesuai! ✅
