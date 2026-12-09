<?php
require_once __DIR__ . '/class/Database.php';
try {
    $db = new Database();
    echo "Koneksi database berhasil!";
} catch (Throwable $e) {
    echo "Koneksi database gagal. Periksa config.php dan pastikan MySQL aktif.";
}
