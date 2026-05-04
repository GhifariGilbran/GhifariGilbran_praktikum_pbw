<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("location:index.php");
    exit();
}
include 'koneksi.php';
$result = $conn->query("SELECT * FROM Buku");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'nav.php'; ?>
    <div class="container mt-4">
        <h3>Selamat Datang, <?php echo $_SESSION['username']; ?></h3>
        <table class="table table-bordered mt-3">
            <tr class="table-dark">
                <th>Judul</th><th>Penulis</th><th>Harga</th><th>Aksi</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['Judul'] ?></td>
                <td><?= $row['Penulis'] ?></td>
                <td>Rp<?= number_format($row['Harga']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="hapus.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>