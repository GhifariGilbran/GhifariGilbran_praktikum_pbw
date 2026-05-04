<?php
session_start();
// Proteksi: Cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("location:index.php");
    exit();
}

include 'koneksi.php';
// Ambil data buku untuk ditampilkan ke user
$result = $conn->query("SELECT * FROM Buku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku - Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Toko Buku Online</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link active text-white me-3">Halo, <?= $_SESSION['username']; ?> (User)</span>
                <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Daftar Katalog Buku</h2>
        <div class="row">
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['Judul']) ?></h5>
                        <p class="card-text text-muted">Penulis: <?= htmlspecialchars($row['Penulis']) ?></p>
                        <p class="card-text">Tahun: <?= $row['Tahun_Terbit'] ?></p>
                        <h6 class="text-primary">Harga: Rp<?= number_format($row['Harga'], 0, ',', '.') ?></h6>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <small class="text-muted">Stok tersedia: <?= $row['stok'] ?></small>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>