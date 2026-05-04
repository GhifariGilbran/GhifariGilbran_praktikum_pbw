<?php
$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan jika pakai Laragon default
$db   = "pertemuan_9"; // Sesuaikan dengan nama database di terminal tadi

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

?>