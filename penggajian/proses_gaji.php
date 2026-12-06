<?php

require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = filter_var(
    $_POST['karyawan_id'] ?? null,
    FILTER_VALIDATE_INT
);

$potongan = filter_var(
    $_POST['potongan'] ?? null,
    FILTER_VALIDATE_FLOAT
);

$tanggal = $_POST['tanggal'] ?? '';

$date = DateTimeImmutable::createFromFormat(
    '!Y-m-d',
    $tanggal
);

if (
    !$id ||
    $potongan === false ||
    $potongan < 0 ||
    !$date ||
    $date->format('Y-m-d') !== $tanggal
) {
    exit("Data penggajian tidak valid.");
}

$stmt = $conn->prepare(
    "SELECT gaji_pokok, tunjangan
     FROM karyawan
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$karyawan = $stmt->get_result()->fetch_assoc();

if (!$karyawan) {
    exit("Karyawan tidak ditemukan.");
}

$gaji_pokok = (float)$karyawan['gaji_pokok'];
$tunjangan  = (float)$karyawan['tunjangan'];

$total_gaji = $gaji_pokok + $tunjangan;

/* tidak boleh gaji dua kali dalam bulan yang sama */

$cek = $conn->prepare(
    "SELECT id
     FROM penggajian
     WHERE karyawan_id = ?
     AND MONTH(tanggal) = MONTH(?)
     AND YEAR(tanggal) = YEAR(?)"
);

$cek->bind_param(
    "iss",
    $id,
    $tanggal,
    $tanggal
);

$cek->execute();

if ($cek->get_result()->num_rows > 0) {
    header(
    "Location: index.php?error=gaji_sudah_ada"
);
exit;
}

/* maksimal potongan 50% */

if ($potongan > ($total_gaji * 0.5)) {
    exit(
        "Potongan tidak boleh lebih dari 50% total gaji."
    );
}

$gaji_bersih = $total_gaji - $potongan;

$simpan = $conn->prepare(
    "INSERT INTO penggajian
    (
        karyawan_id,
        tanggal,
        gaji_pokok,
        tunjangan,
        potongan,
        gaji_bersih
    )
    VALUES (?, ?, ?, ?, ?, ?)"
);

$simpan->bind_param(
    "isdddd",
    $id,
    $tanggal,
    $gaji_pokok,
    $tunjangan,
    $potongan,
    $gaji_bersih
);

$simpan->execute();

header("Location: index.php");
exit;