<?php
declare(strict_types=1);

// koneksi database
// sesuaikan dengan database hosting atau lokal

$host = 'localhost';
$dbname = 'db_peminjaman_multimedia3';
$username = 'root';
$password = '';

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);