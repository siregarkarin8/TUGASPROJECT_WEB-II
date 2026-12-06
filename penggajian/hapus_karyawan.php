<?php

require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = filter_var(
    $_POST['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id) {
    exit("ID karyawan tidak valid.");
}

/* hapus dulu riwayat penggajian */
$hapusRiwayat = $conn->prepare(
    "DELETE FROM penggajian
     WHERE karyawan_id = ?"
);

$hapusRiwayat->bind_param("i", $id);
$hapusRiwayat->execute();

/* lalu hapus karyawan */
$stmt = $conn->prepare(
    "DELETE FROM karyawan
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;