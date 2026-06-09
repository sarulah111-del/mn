<?php
session_start();

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nusabeli');

// Koneksi Database (aktifkan jika ingin pakai MySQL)
// $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
// if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// ── Demo users (ganti dengan query DB di produksi) ──
$DEMO_USERS = [
    ['email' => 'user@nusabeli.com',  'password' => '12345',   'nama' => 'Budi Santoso'],
    ['email' => 'admin@nusabeli.com', 'password' => 'admin123', 'nama' => 'Admin NusaBeli'],
];

function isLoggedIn(): bool {
    return isset($_SESSION['user']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function getCurrentUser(): ?array {
    return $_SESSION['user'] ?? null;
}
