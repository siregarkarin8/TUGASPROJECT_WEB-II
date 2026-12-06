<?php
require "koneksi.php";

$data = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

$riwayat = $conn->query(
    "SELECT p.*, k.nama
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Penggajian Karyawan</title>

<style>

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f4f7fc;
    margin: 0;
    color: #1f2937;
}

header{
    background:linear-gradient(
        135deg,
        #0f172a,
        #2563eb
    );
    color:white;
    padding:50px;
    text-align:center;

    border-bottom-left-radius:35px;
    border-bottom-right-radius:35px;

    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.container{
    max-width:1350px;
    margin:-60px auto 30px;
    padding:0 20px;
    position:relative;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:left;
}

th{
    background:#1e3a5f;
    color:white;
}

input,select{
    padding:10px;
    margin:6px;
    border:1px solid #ccc;
    border-radius:5px;
}

button, .btn {
    background: #2563eb;
    color: white;
    padding: 10px 14px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: 0.3s;
}
    button:hover,
.btn:hover {
    opacity: 0.9;
}

.success {
    background: #16a34a;
}

.danger {
    background: #dc2626;
}

.danger{
    background:#c62828;
}

.success{
    background:#218838;
}

.table-wrap{
    overflow-x:auto;
}
.error-box{
    background:#fee2e2;
    color:#b91c1c;
    border:1px solid #fecaca;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    font-weight:bold;
}

</style>

</head>
<body>

<header>
    <h1>Sistem Informasi Penggajian Karyawan</h1>
    <p>Aplikasi PHP dan MySQL</p>
</header>

<div class="container">
    <?php if(isset($_GET['error'])): ?>

    <div class="error-box">

        <?php

        if($_GET['error'] == 'gaji_sudah_ada'){
            echo "Gaji untuk bulan ini sudah diproses.";
        }

        ?>

    </div>

<?php endif; ?>

<div class="card">
<h2>Tambah Karyawan</h2>

<form action="tambah_karyawan.php" method="POST">

<input
type="text"
name="nama"
placeholder="Nama Karyawan"
required>

<select
name="jabatan"
id="jabatan"
required
onchange="isiGaji()">

<option value="">Pilih Jabatan</option>

<option
value="Manager"
data-gaji="12000000"
data-tunjangan="1500000">
Manager
</option>

<option
value="Supervisor"
data-gaji="8500000"
data-tunjangan="1000000">
Supervisor
</option>

<option
value="HRD"
data-gaji="7000000"
data-tunjangan="850000">
HRD
</option>

<option
value="IT Support"
data-gaji="6500000"
data-tunjangan="750000">
IT Support
</option>

<option
value="Akuntan"
data-gaji="7500000"
data-tunjangan="900000">
Akuntan
</option>

<option
value="Sekretaris"
data-gaji="6000000"
data-tunjangan="500000">
Sekretaris
</option>

<option
value="Customer Service"
data-gaji="5000000"
data-tunjangan="400000">
Customer Service
</option>

</select>

<input
type="number"
name="gaji_pokok"
id="gaji_pokok"
placeholder="Gaji Pokok"
readonly
required>

<input
type="number"
name="tunjangan"
id="tunjangan"
placeholder="Tunjangan"
readonly
required>

<button type="submit">
Simpan
</button>

</form>
</div>

<div class="card">

<h2>Data Karyawan</h2>

<div class="table-wrap">

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Jabatan</th>
<th>Gaji Pokok</th>
<th>Tunjangan</th>
<th>Aksi</th>
</tr>

<?php $no = 1; ?>

<?php while($row = $data->fetch_assoc()): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= e($row['nama']) ?></td>

<td><?= e($row['jabatan']) ?></td>

<td><?= rupiah($row['gaji_pokok']) ?></td>

<td><?= rupiah($row['tunjangan']) ?></td>

<td>

<form
action="hapus_karyawan.php"
method="POST"
onsubmit="return confirm('Hapus karyawan?')">

<input
type="hidden"
name="id"
value="<?= (int)$row['id'] ?>">

<button class="danger">
Hapus
</button>

</form>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<div class="card">

<h2>Proses Penggajian</h2>

<form action="proses_gaji.php" method="POST">

<select name="karyawan_id" required>

<?php

$list = $conn->query(
"SELECT id,nama FROM karyawan ORDER BY nama"
);

while($k = $list->fetch_assoc()):

?>

<option value="<?= $k['id'] ?>">
<?= e($k['nama']) ?>
</option>

<?php endwhile; ?>

</select>

<input
type="date"
name="tanggal"
value="<?= date('Y-m-d') ?>"
required>

<input
type="number"
name="potongan"
value="0"
min="0"
required>

<button
class="success"
type="submit">
Hitung dan Simpan Gaji
</button>

</form>

</div>

<div class="card">

<h2>Riwayat Penggajian</h2>

<div class="table-wrap">

<table>

<tr>
<th>Tanggal</th>
<th>Karyawan</th>
<th>Gaji Pokok</th>
<th>Tunjangan</th>
<th>Potongan</th>
<th>Gaji Bersih</th>
<th>Aksi</th>
</tr>

<?php while ($g = $riwayat->fetch_assoc()): ?>

<tr>

<td><?= e($g['tanggal']) ?></td>

<td><?= e($g['nama']) ?></td>

<td><?= rupiah($g['gaji_pokok']) ?></td>

<td><?= rupiah($g['tunjangan']) ?></td>

<td><?= rupiah($g['potongan']) ?></td>

<td>
<strong><?= rupiah($g['gaji_bersih']) ?></strong>
</td>

<td>
<a
class="btn"
href="slip_gaji.php?id=<?= $g['id'] ?>">
Slip Gaji
</a>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</div>

<script>

function isiGaji(){

    const jabatan =
        document.getElementById("jabatan");

    const pilihan =
        jabatan.options[
            jabatan.selectedIndex
        ];

    document.getElementById(
        "gaji_pokok"
    ).value =
        pilihan.dataset.gaji || "";

    document.getElementById(
        "tunjangan"
    ).value =
        pilihan.dataset.tunjangan || "";
}

</script>

</body>
</html>
