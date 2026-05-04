<?php
session_start();
if (!isset($_SESSION['username'])) { header("location:index.php"); exit(); }
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM Buku WHERE ID = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // DEBUG: Redirect ke admin.php
        echo "<script>alert('Data berhasil dihapus.'); window.location.href = 'admin.php';</script>";
    }
}
?>