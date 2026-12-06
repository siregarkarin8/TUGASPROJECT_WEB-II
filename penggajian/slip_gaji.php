<?php

require "koneksi.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k
     ON p.karyawan_id = k.id
     WHERE p.id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    exit("Slip gaji tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slip Gaji</title>

    <style>

    body{
        font-family: Arial, sans-serif;
        background:#f4f6f9;
        margin:0;
        padding:30px;
    }

    .slip{
        max-width:700px;
        margin:auto;
        background:white;
        padding:30px;
        border-radius:10px;
        box-shadow:0 2px 10px rgba(0,0,0,0.1);
    }

    h1{
        text-align:center;
        color:#174ea6;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
    }

    td{
        padding:10px;
        border-bottom:1px solid #ddd;
    }

    .total{
        font-size:20px;
        font-weight:bold;
        color:green;
    }

    .btn{
        background:#174ea6;
        color:white;
        padding:12px 18px;
        border:none;
        border-radius:5px;
        cursor:pointer;
        text-decoration:none;
        display:inline-block;
        margin-top:20px;
    }

    @media print{
        .btn{
            display:none;
        }
    }

    </style>
</head>

<body>

<div class="slip">

    <h1>SLIP GAJI KARYAWAN</h1>

    <hr>

    <table>

        <tr>
            <td>Nama</td>
            <td><?= e($data['nama']) ?></td>
        </tr>

        <tr>
            <td>Jabatan</td>
            <td><?= e($data['jabatan']) ?></td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td><?= e($data['tanggal']) ?></td>
        </tr>

    </table>

    <br>

    <table>

        <tr>
            <td>Gaji Pokok</td>
            <td><?= rupiah($data['gaji_pokok']) ?></td>
        </tr>

        <tr>
            <td>Tunjangan</td>
            <td><?= rupiah($data['tunjangan']) ?></td>
        </tr>

        <tr>
            <td>Potongan</td>
            <td><?= rupiah($data['potongan']) ?></td>
        </tr>

        <tr>
            <td class="total">Gaji Bersih</td>
            <td class="total">
                <?= rupiah($data['gaji_bersih']) ?>
            </td>
        </tr>

    </table>

    <button
        class="btn"
        onclick="window.print()">
        Cetak Slip Gaji
    </button>

    <a class="btn" href="index.php">
        Kembali
    </a>

</div>

</body>
</html>
