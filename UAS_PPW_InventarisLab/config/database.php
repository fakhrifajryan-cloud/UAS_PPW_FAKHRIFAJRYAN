<?php
// =========================================================
// Konfigurasi koneksi database menggunakan PDO
// =========================================================

$host = 'localhost';
$dbname = 'lab_inventaris';
$username = 'root';   // sesuaikan dengan user MySQL Anda
$password = '';        // sesuaikan dengan password MySQL Anda

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}
