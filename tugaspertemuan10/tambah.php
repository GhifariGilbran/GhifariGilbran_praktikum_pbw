<?php
session_start();
// 1. Proteksi Halaman: Cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("location:index.php");
    exit();
}

include 'koneksi.php'; // Pastikan file ini ada di folder yang sama

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // 2. Gunakan variabel $conn (sesuai isi koneksi.php kamu)
    $stmt = $conn->prepare("INSERT INTO Buku (Judul, Penulis, Tahun_Terbit, Harga, stok) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("ssiii", $judul, $penulis, $tahun_terbit, $harga, $stok);

        if ($stmt->execute()) {
            echo "<script>alert('Buku berhasil ditambahkan!'); window.location.href='admin.php';</script>";
            exit();
        } else {
            $message = "Gagal menyimpan: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Kesalahan Query: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'nav.php'; ?>

    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Tambah Buku Baru</h4>
            </div>
            <div class="card-body">
                <?php if ($message != ""): ?>
                    <div class="alert alert-danger"><?php echo $message; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" class="form-control" name="penulis" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" class="form-control" name="tahun_terbit" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="harga" required>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">Simpan Buku</button>
                        <a href="admin.php" class="btn btn-link">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>