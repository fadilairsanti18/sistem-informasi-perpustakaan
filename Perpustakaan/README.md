# 📚 Sistem Informasi Perpustakaan

Sistem Informasi Perpustakaan adalah aplikasi berbasis web yang dibangun menggunakan PHP Native dan MySQL untuk membantu proses pengelolaan perpustakaan secara digital. Sistem ini menyediakan fitur manajemen buku, anggota, kategori, serta transaksi peminjaman buku secara terintegrasi.

---

# 🎯 Problem Solving

Aplikasi ini dibuat untuk membantu menyelesaikan beberapa permasalahan yang sering terjadi dalam pengelolaan perpustakaan, seperti:

- Pendataan buku yang masih dilakukan secara manual.
- Kesulitan dalam mengelola data anggota perpustakaan.
- Pencatatan peminjaman dan pengembalian buku yang kurang terorganisir.
- Sulit memantau ketersediaan buku dan status peminjaman.
- Membantu petugas perpustakaan dalam mengelola data dengan lebih cepat dan efisien.

---

# ✨ Fungsi Utama

## 1. Dashboard

Menampilkan ringkasan informasi perpustakaan seperti:

- Total Buku
- Total Anggota
- Total Kategori
- Total Peminjaman

![Dashboard](screenshots/dashboard.png)

---

## 2. Manajemen Buku

Fitur CRUD (Create, Read, Update, Delete) untuk data buku.

- Tambah Buku
- Lihat Data Buku
- Edit Buku
- Hapus Buku

![Data Buku](screenshots/buku.png)

---

## 3. Manajemen Anggota

Fitur CRUD untuk data anggota perpustakaan.

- Tambah Anggota
- Upload Foto KTP
- Edit Anggota
- Hapus Anggota

![Data Anggota](screenshots/anggota.png)

---

## 4. Manajemen Kategori

Fitur CRUD untuk kategori buku.

- Tambah Kategori
- Edit Kategori
- Hapus Kategori

![Data Kategori](screenshots/kategori.png)

---

## 5. Manajemen Peminjaman

Fitur pengelolaan transaksi peminjaman buku.

- Tambah Peminjaman
- Pengembalian Buku
- Perhitungan Denda Otomatis
- Status Dipinjam dan Dikembalikan

![Data Peminjaman](screenshots/peminjaman.png)

---

# 🗄️ Struktur Database

Sistem menggunakan 5 tabel utama:

## Tabel Buku

- id_buku (PK)
- kategori_id (FK)
- judul
- pengarang
- penerbit
- tahun_terbit
- stok

## Tabel Anggota

- id_anggota (PK)
- nama
- email
- no_hp
- foto_ktp
- tgl_daftar
- status

## Tabel Kategori

- id_kategori (PK)
- nama_kategori
- deskripsi

## Tabel Petugas

- id_petugas (PK)
- nama
- username
- password

## Tabel Peminjaman

- id_peminjaman (PK)
- anggota_id (FK)
- buku_id (FK)
- petugas_id (FK)
- tgl_pinjam
- tgl_kembali_rencana
- tgl_kembali_aktual
- status
- denda

---

# 🔗 Relasi Database

- Kategori → Buku
- Anggota → Peminjaman
- Buku → Peminjaman
- Petugas → Peminjaman

Relasi diterapkan menggunakan Primary Key dan Foreign Key untuk menjaga integritas data.

---

# 🛣️ Struktur Routing Sistem

Aplikasi menggunakan skema routing berbasis folder (modular routing) sehingga setiap fitur memiliki direktori tersendiri dan mudah dikelola.

### Modul Buku

```text
/buku/index.php
/buku/tambah.php
/buku/simpan.php
/buku/edit.php
/buku/hapus.php
```

### Modul Anggota

```text
/anggota/index.php
/anggota/tambah.php
/anggota/simpan.php
/anggota/edit.php
/anggota/hapus.php
```

### Modul Kategori

```text
/kategori/index.php
/kategori/tambah.php
/kategori/simpan.php
/kategori/edit.php
/kategori/hapus.php
```

### Modul Peminjaman

```text
/peminjaman/index.php
/peminjaman/tambah.php
/peminjaman/simpan.php
/peminjaman/edit.php
/peminjaman/hapus.php
```

Struktur routing ini dibuat agar sistem lebih rapi, konsisten, mudah dipelihara, dan mudah dikembangkan di masa mendatang.

---

# 🛠️ Teknologi & Tools

- **PHP Native**
  - Bahasa pemrograman utama untuk membangun aplikasi.

- **MySQL**
  - Database untuk menyimpan seluruh data sistem.

- **phpMyAdmin**
  - Alat manajemen database MySQL.

- **HTML5**
  - Struktur halaman web.

- **CSS3**
  - Styling dan tampilan antarmuka.

- **JavaScript**
  - Interaksi pengguna pada halaman web.

- **XAMPP**
  - Web server lokal dan database server.

- **Visual Studio Code**
  - Editor kode program.

- **GitHub**
  - Repository dan version control project.

---

# 📁 Struktur Proyek


* `dashboard.php`
  * Dashboard utama yang menampilkan statistik buku, anggota, kategori, dan peminjaman.

* `koneksi.php`
  * Konfigurasi koneksi database MySQL.

* `anggota/index.php`
  * Halaman manajemen data anggota.

* `buku/index.php`
  * Halaman manajemen data buku.

* `kategori/index.php`
  * Halaman manajemen data kategori buku.

* `peminjaman/index.php`
  * Halaman manajemen transaksi peminjaman buku.

* `assets/style.css`
  * File CSS utama untuk tampilan aplikasi.

* `upload/`
  * Folder penyimpanan file upload seperti foto KTP anggota.

* `screenshots/`
  * Folder dokumentasi tampilan aplikasi yang digunakan pada README.

---

# 🚀 Cara Menjalankan Aplikasi

## 1. Clone Repository
```bash
git clone https://github.com/fadialirsanti18/sistem-informasi-perpustakaan.git
```

## 2. Pindahkan Project
Simpan folder project ke:

```text
C:\xampp\htdocs\
```

## 3. Jalankan XAMPP
Aktifkan:

- Apache
- MySQL

## 4. Import Database
- Buka phpMyAdmin
- Buat database:

```sql
perpustakaan_dbs
```

- Import file database `.sql`

## 5. Jalankan Aplikasi
Buka browser:

```text
http://localhost/Perpustakaan
```

---

# 📝 Catatan
Project ini dibuat untuk memenuhi tugas Software Development Track dengan menerapkan:

- CRUD (Create, Read, Update, Delete)
- Relasi Database
- Primary Key & Foreign Key
- Upload File/Gambar
- Routing Modular
- Dashboard Monitoring
- Sistem Peminjaman Perpustakaan