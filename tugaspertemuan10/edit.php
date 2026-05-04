<?php
session_start();
// 1. Proteksi Halaman
if (!isset($_SESSION['username'])) {
    header("location:index.php");
    exit();
}

include 'koneksi.php';

$id = $_GET['id'] ?? 0;
$message = "";

// 2. Ambil data lama berdasarkan ID
// Pastikan menggunakan $conn sesuai koneksi.php
$stmt = $conn->prepare("SELECT * FROM Buku WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Jika ID tidak ditemukan di database
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='admin.php';</script>";
    exit();
}

// 3. Proses Update Data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $stmt_update = $conn->prepare("UPDATE Buku SET Judul = ?, Penulis = ?, Tahun_Terbit = ?, Harga = ?, stok = ? WHERE ID = ?");
    $stmt_update->bind_param("ssiiii", $judul, $penulis, $tahun_terbit, $harga, $stok, $id);

    if ($stmt_update->execute()) {
        // Balikkan ke admin.php, bukan index.php
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='admin.php';</script>";
        exit();
    } else {
        $message = "Gagal update: " . $stmt_update->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'nav.php'; ?>

    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Edit Data Buku</h4>
            </div>
            <div class="card-body">
                <?php if ($message != ""): ?>
                    <div class="alert alert-danger"><?php echo $message; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($data['Judul']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" class="form-control" name="penulis" value="<?= htmlspecialchars($data['Penulis']) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" class="form-control" name="tahun_terbit" value="<?= $data['Tahun_Terbit'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" value="<?= $data['stok'] ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="harga" value="<?= (int)$data['Harga'] ?>" required>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="admin.php" class="btn btn-link text-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>