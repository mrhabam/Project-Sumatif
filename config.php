<?php
// Konfigurasi koneksi database
// Sesuaikan dengan pengaturan di Laragon / phpMyAdmin Anda

$db_host = 'localhost';      // biasanya: localhost
$db_user = 'root';           // default Laragon/XAMPP: root
$db_pass = '';               // default Laragon/XAMPP: kosong
$db_name = 'nama_database_anda'; // GANTI dengan nama database Anda

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($koneksi->connect_error) {
    die('Koneksi ke database gagal: ' . $koneksi->connect_error);
}

// Set charset (optional tapi disarankan)
$koneksi->set_charset('utf8mb4');



