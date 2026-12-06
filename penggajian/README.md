# Sistem Informasi Penggajian Karyawan

## Deskripsi

Sistem Informasi Penggajian Karyawan adalah aplikasi berbasis PHP dan MySQL yang digunakan untuk mengelola data karyawan serta melakukan proses perhitungan gaji secara otomatis. Sistem ini membantu bagian administrasi dalam menyimpan data karyawan, menghitung gaji berdasarkan jabatan, memberikan tunjangan, menghitung potongan, serta menghasilkan slip gaji.

---

## Fitur Utama

### 1. Manajemen Data Karyawan
- Menambah data karyawan.
- Menentukan jabatan karyawan.
- Menentukan gaji pokok berdasarkan jabatan.
- Menentukan tunjangan berdasarkan jabatan.
- Menghapus data karyawan.

### 2. Proses Penggajian
- Memilih karyawan yang akan digaji.
- Menentukan tanggal penggajian.
- Menambahkan potongan gaji.
- Menghitung gaji bersih secara otomatis.

### 3. Validasi Sistem
- Mencegah proses gaji ganda dalam bulan yang sama.
- Membatasi potongan maksimal 50% dari total gaji.
- Memvalidasi data input sebelum disimpan.

### 4. Riwayat Penggajian
- Menyimpan seluruh data penggajian.
- Menampilkan riwayat penggajian.
- Menampilkan detail gaji pokok, tunjangan, potongan, dan gaji bersih.

### 5. Slip Gaji
- Membuat slip gaji untuk setiap transaksi penggajian.
- Slip dapat dicetak sebagai bukti pembayaran gaji.

---

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- MySQLi

---

## Struktur Folder

```text
penggajian/
│
├── database.sql
├── koneksi.php
├── index.php
├── tambah_karyawan.php
├── edit_karyawan.php
├── hapus_karyawan.php
├── proses_gaji.php
├── slip_gaji.php
└── README.md
```

---

## Fungsi File

### koneksi.php
Berfungsi untuk menghubungkan aplikasi dengan database MySQL.

### index.php
Halaman utama aplikasi yang digunakan untuk:
- Menambah data karyawan.
- Menampilkan data karyawan.
- Memproses penggajian.
- Menampilkan riwayat penggajian.

### tambah_karyawan.php
Berfungsi untuk menyimpan data karyawan baru ke database.

### edit_karyawan.php
Berfungsi untuk mengubah data karyawan yang sudah tersimpan.

### hapus_karyawan.php
Berfungsi untuk menghapus data karyawan dari database.

### proses_gaji.php
Berfungsi untuk:
- Mengambil data karyawan.
- Menghitung total gaji.
- Menghitung potongan.
- Menghitung gaji bersih.
- Menyimpan hasil penggajian ke database.

### slip_gaji.php
Berfungsi untuk menampilkan dan mencetak slip gaji karyawan.

### database.sql
Berisi struktur database dan tabel yang digunakan oleh aplikasi.

---

## Perhitungan Gaji

Rumus yang digunakan dalam aplikasi:

```text
Total Gaji = Gaji Pokok + Tunjangan

Gaji Bersih = Total Gaji - Potongan
```

Validasi yang diterapkan:

```text
Potongan maksimal = 50% dari total gaji
```

Penggajian tidak dapat dilakukan lebih dari satu kali dalam bulan yang sama untuk karyawan yang sama.

---

## Data Jabatan

| Jabatan | Gaji Pokok | Tunjangan |
|----------|------------|------------|
| Manager | Rp12.000.000 | Rp1.500.000 |
| Supervisor | Rp8.500.000 | Rp1.000.000 |
| HRD | Rp7.000.000 | Rp850.000 |
| IT Support | Rp6.500.000 | Rp750.000 |
| Akuntan | Rp7.500.000 | Rp900.000 |
| Sekretaris | Rp6.000.000 | Rp500.000 |
| Customer Service | Rp5.000.000 | Rp400.000 |

---

## Cara Menjalankan Program

1. Jalankan Apache dan MySQL pada XAMPP.
2. Buat database sesuai konfigurasi aplikasi.
3. Import file `database.sql`.
4. Simpan folder `penggajian` ke dalam folder `htdocs`.
5. Buka browser.
6. Jalankan aplikasi melalui:

```text
http://localhost/penggajian
```

atau sesuai konfigurasi server yang digunakan.

---

## Alur Penggunaan

1. Menambahkan data karyawan.
2. Memilih jabatan karyawan.
3. Sistem mengisi gaji pokok dan tunjangan secara otomatis.
4. Menyimpan data karyawan.
5. Memilih karyawan pada menu penggajian.
6. Mengisi tanggal dan potongan gaji.
7. Menjalankan proses penggajian.
8. Sistem menghitung dan menyimpan gaji bersih.
9. Slip gaji dapat dilihat dan dicetak.

---

## Pengembang

Proyek ini dibuat sebagai tugas mata kuliah Pemrograman Web.