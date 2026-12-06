# Sistem Kasir Minimarket

## Deskripsi
Sistem Kasir Minimarket adalah aplikasi berbasis PHP dan MySQL yang digunakan untuk mengelola data barang dan melakukan transaksi penjualan. Sistem ini memungkinkan pengguna menambahkan barang, melihat stok barang, melakukan transaksi pembelian, menghitung total belanja, menghitung kembalian, serta menyimpan data transaksi ke database.

## Fitur

- Menambah data barang.
- Menampilkan daftar barang.
- Menampilkan harga dan stok barang.
- Menambahkan barang ke keranjang belanja.
- Mengatur jumlah pembelian.
- Menghitung total belanja otomatis.
- Menghitung kembalian otomatis.
- Menyimpan transaksi penjualan.
- Mengurangi stok barang setelah transaksi berhasil.
- Menampilkan struk transaksi.

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- PDO (PHP Data Objects)

## Struktur Project

```text
kasir_minimarket/
│
├── database.sql
├── index.php
├── koneksi.php
├── tambah_barang.php
├── transaksi.php
└── README.md
```

## Fungsi File

### koneksi.php
Digunakan untuk menghubungkan aplikasi dengan database MySQL menggunakan PDO.

### index.php
Menampilkan daftar seluruh barang yang tersedia di minimarket.

### tambah_barang.php
Digunakan untuk menambahkan data barang baru ke database.

### transaksi.php
Digunakan untuk melakukan proses transaksi penjualan, menghitung total belanja, menghitung kembalian, menyimpan transaksi, dan mengurangi stok barang.

### database.sql
Digunakan untuk menyimpan struktur database dan tabel yang digunakan oleh aplikasi.

## Cara Menjalankan Program

1. Jalankan Apache dan MySQL pada XAMPP.
2. Buat database bernama:

```sql
db_minimarket
```

3. Import database jika file SQL tersedia.
4. Letakkan folder proyek pada folder `htdocs`.
5. Buka browser.
6. Akses:

```text
http://localhost/kasir_minimarket
```

atau

```text
http://localhost:8080/kasir_minimarket
```

sesuai konfigurasi Apache yang digunakan.

## Pengembang

Proyek ini dibuat sebagai tugas mata kuliah Pemrograman Web.

