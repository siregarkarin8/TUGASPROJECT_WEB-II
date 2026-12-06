<?php

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "db_penggajian";
$port = 3306;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die($conn->connect_error);
}

$conn->set_charset("utf8mb4");

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function e($text) {
    return htmlspecialchars(
        (string)$text,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>