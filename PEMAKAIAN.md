# SIBER - Panduan Pemakaian
Sistem Informasi Bed Management | v1.0

---

## Setup Awal

1. Pastikan Laragon sudah running — Apache + MySQL hijau
2. Buka `http://localhost/phpmyadmin`
3. Buat database baru: `siber_db`
4. Klik `siber_db` → tab **Import** → pilih `database.sql` → klik **Go**
5. Sesuaikan `config.php` jika password MySQL bukan kosong:
   ```php
   define('DB_PASS', 'password_mysql_kamu');
   ```
6. Buka browser: `http://localhost/siber`

---

## Akun Login Default

| Username         | Password | Role    |
|------------------|----------|---------|
| admin            | password | ADMIN   |
| petugas_igd      | password | IGD     |
| petugas_bangsal  | password | BANGSAL |

---

## Menu & Akses per Role

| Menu             | ADMIN | IGD | BANGSAL |
|------------------|-------|-----|---------|
| Dashboard        | v     | v   | v       |
| Bed Management   | v     | v   | v       |
| Pasien           | v     | v   | v       |
| User Management  | v     | -   | -       |

---

## Alur Penggunaan

### Booking Bed (IGD / ADMIN)
1. Login → klik **Bed Management**
2. Pilih ruangan di sidebar kiri, atau klik **Semua Ruangan** untuk lihat semua
3. Klik bed berwarna **hijau** (Tersedia)
4. Klik **Booking Bed Ini**
5. Isi nama pasien, tanggal check-in, estimasi check-out (opsional), catatan
6. Klik **Konfirmasi Booking** → bed berubah merah (Terisi)

### Selesaikan Booking (IGD / BANGSAL / ADMIN)
1. Klik bed berwarna **merah** (Terisi)
2. Klik **Selesaikan Booking** → konfirmasi di pop-up
3. Bed otomatis berubah ke status **Pembersihan** (kuning)

### Batalkan Booking (IGD / BANGSAL / ADMIN)
1. Klik bed berwarna **merah** (Terisi)
2. Klik **Batalkan Booking** → konfirmasi di pop-up
3. Bed kembali ke status **Tersedia** (hijau)

### Update Status Bed (BANGSAL / ADMIN)
1. Klik bed mana saja
2. Di bagian **Update Status**, pilih:
   - **Tandai Tersedia** → hijau
   - **Tandai Pembersihan** → kuning
   - **Tandai Perbaikan** → abu-abu

### Tambah / Edit / Hapus Bed (BANGSAL / ADMIN)
1. Masuk ke **Bed Management** → pilih ruangan spesifik
2. Klik **+ Tambah Bed** di pojok kanan atas untuk menambah bed baru
3. Hover pada bed card → muncul tombol **Edit** dan **Hapus**
4. Bed tidak bisa dihapus jika masih ada booking aktif

### Tambah / Edit / Hapus Ruangan (BANGSAL / ADMIN)
1. Masuk ke **Bed Management**
2. Klik **+ Tambah Ruangan** di pojok kanan atas
3. Isi nama ruangan dan pilih tipe kelas (VVIP / VIP / Kelas 1 / 2 / 3)
4. Untuk edit atau hapus: hover pada nama ruangan di sidebar → muncul tombol ✎ dan ✕
5. Ruangan tidak bisa dihapus jika masih ada booking aktif di dalamnya

### Lihat Data Pasien (Semua Role)
1. Klik menu **Pasien** di navbar
2. Gunakan tab filter: **Semua / Aktif / Selesai / Dibatalkan**
3. Gunakan kolom pencarian untuk cari berdasarkan nama pasien, kode bed, atau ruangan

### Filter Periode Dashboard (Semua Role)
1. Di halaman **Dashboard**, pilih periode di bar filter:
   - **30 Hari** — default, 30 hari terakhir
   - **90 Hari** — 90 hari terakhir
   - **Semua** — seluruh data sejak awal
   - **Custom** — pilih tanggal dari dan sampai secara manual
2. KPI (BOR, LOS, TOI, BTO) otomatis dihitung ulang sesuai periode

### Kelola User (ADMIN)
1. Klik menu **User Management** di navbar
2. Klik **+ Tambah User** untuk membuat akun baru
3. Klik **Edit** untuk ubah nama, username, role, atau password
4. Klik **Hapus** untuk menghapus user (tidak bisa hapus akun sendiri)
5. Password minimal 6 karakter; saat edit, kosongkan jika tidak ingin mengubah password

---

## Warna Status Bed

| Warna  | Status      | Keterangan                        |
|--------|-------------|-----------------------------------|
| Hijau  | Tersedia    | Bed siap digunakan                |
| Merah  | Terisi      | Bed sedang dipakai pasien         |
| Kuning | Pembersihan | Bed sedang dibersihkan            |
| Abu    | Perbaikan   | Bed dalam perbaikan / tidak aktif |

---

## Dashboard KPI

| Metrik | Keterangan                         | Rumus                                                   |
|--------|------------------------------------|---------------------------------------------------------|
| BOR    | Tingkat pemakaian tempat tidur     | (Hari perawatan / Total bed × Periode) × 100%           |
| LOS    | Rata-rata lama rawat pasien        | Hari perawatan / Jumlah pasien keluar                   |
| TOI    | Rata-rata hari tempat tidur kosong | (Total bed × Periode − Hari perawatan) / Pasien keluar  |
| BTO    | Frekuensi penggunaan tempat tidur  | Jumlah pasien keluar / Total bed                        |

---

## Struktur File

```
siber/
├── index.php           Halaman login
├── dashboard.php       Dashboard KPI & booking terbaru
├── beds.php            Grid bed per ruangan + CRUD bed & ruangan
├── pasien.php          Data seluruh pasien + search & filter
├── booking.php         Form booking bed
├── users.php           Manajemen user (admin only)
├── api.php             AJAX endpoint semua aksi
├── config.php          Koneksi database
├── functions.php       Helper & query functions
├── auth.php            Proses login
├── logout.php          Logout
├── database.sql        Schema & data awal
├── PEMAKAIAN.md        Panduan ini
├── partials/
│   ├── navbar.php      Navigasi atas
│   └── footer.php      Footer bawah
└── assets/
    ├── style.css       Semua styling
    ├── app.js          JavaScript (modal, CRUD, toast, konfirmasi)
    └── logo.png        Logo SIBER
```

---

## Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Halaman tidak bisa dibuka | Pastikan Laragon running dan folder ada di `C:\laragon\www\siber` |
| Error "Access denied" | Cek `DB_PASS` di `config.php` sesuai password MySQL |
| Import database 0 queries | Pastikan sudah pilih database `siber_db` sebelum import, bukan root |
| Booking error "Terjadi kesalahan" | Pastikan role user valid (admin / igd / bangsal) |
| Bed tidak bisa dihapus | Selesaikan atau batalkan booking aktif pada bed tersebut dulu |
| Ruangan tidak bisa dihapus | Selesaikan semua booking aktif di ruangan tersebut dulu |
| Pop-up tidak muncul | Pastikan JavaScript tidak diblokir browser |

---

## Arsitektur Teknis

### Server-side (PHP)

| File | Fungsi |
|------|--------|
| `config.php` | Koneksi PDO ke MySQL + session_start |
| `functions.php` | Semua query & helper function |
| `auth.php` | Proses login + validasi password bcrypt |
| `api.php` | Semua endpoint AJAX — response JSON |
| `booking.php` | Form booking dengan validasi server |
| `dashboard.php` | Kalkulasi KPI berdasarkan filter periode |
| `beds.php` | Render grid bed + logika CRUD |
| `pasien.php` | Query semua booking + search & filter |
| `users.php` | Manajemen akun pengguna |

### Client-side (JavaScript + CSS)

| File / Lokasi | Fungsi |
|---------------|--------|
| `assets/app.js` | Modal bed, toast notifikasi, pop-up konfirmasi, CRUD bed, auto-refresh status bed tiap 30 detik |
| `assets/style.css` | Seluruh styling + responsive layout |
| Inline script `beds.php` | CRUD ruangan — `openRoomModal`, `closeRoomModal`, `deleteRoom` |
| Inline script `users.php` | CRUD user — `openUserModal`, `deleteUser` |
| Inline script `dashboard.php` | Toggle custom date range filter periode |

### Komunikasi Client ↔ Server

Semua aksi real-time menggunakan `fetch()` ke `api.php` dengan response JSON — update status bed, booking, cancel, selesaikan booking, CRUD bed/ruangan/user tidak memerlukan reload halaman penuh.

### Endpoint `api.php`

| Action | Method | Akses |
|--------|--------|-------|
| `bed_detail` | GET | Semua |
| `room_beds` | GET | Semua |
| `dashboard_stats` | GET | Semua |
| `update_status` | POST | BANGSAL, ADMIN |
| `complete_booking` | POST | IGD, BANGSAL, ADMIN |
| `cancel_booking` | POST | IGD, BANGSAL, ADMIN |
| `add_bed` | POST | BANGSAL, ADMIN |
| `edit_bed` | POST | BANGSAL, ADMIN |
| `delete_bed` | POST | BANGSAL, ADMIN |
| `add_room` | POST | BANGSAL, ADMIN |
| `edit_room` | POST | BANGSAL, ADMIN |
| `delete_room` | POST | BANGSAL, ADMIN |
| `add_user` | POST | ADMIN |
| `edit_user` | POST | ADMIN |
| `delete_user` | POST | ADMIN |
