<!DOCTYPE html>
<html>
<head>
    <title>UTS | PBW</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>pendaftaran belanja alat tulis berbasis web</h2>

<form method="post" action="">
    NIM: <input type="text" name="nim"><br><br>
    Nama: <input type="text" name="nama"><br><br>
    Email: <input type="text" name="email"><br><br>
    Pilih Barang: <label class="label">Pilih barang</label>
          <select class="select" name="barang">
            <option>Pensil</option>
            <option>Buku</option>
            <option>Penghapus</option>
          </select> <br><br>
    Jumlah: <input type="number" name="jumlah" min="1" value="1"><br><br>
    Jenis Layanan: <label class="label">Pilih layanan</label><br><br>
          <select class="select" name="layanan">
            <option>Reguler</option>
            <option>Prioritas</option>
          </select> <br><br>
    <input type="submit" name="hitung" value="Hitung">
</form>

</div>

<?php
if (isset($_POST['hitung'])) {
    $nim = $_POST['nim'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $barang = $_POST['barang'] ?? '';
    $layanan = $_POST['layanan'] ?? '';
    $jumlah = (int)($_POST['jumlah'] ?? 1);

    $prices = [
        "Pensil" => 3000,
        "Buku" => 10000,
        "Penghapus" => 5000
    ];

    $service_fees = [
        "Reguler" => 1000,
        "Prioritas" => 2500
    ];

    $pajakPersen = 0.15;

    $harga_satuan = $prices[$barang] ?? 0;
    $harga_total = $harga_satuan * $jumlah;
    $pajak = $harga_total * $pajakPersen;
    $biayaLayanan = $service_fees[$layanan] ?? 0;
    $totalBayar = $harga_total + $pajak + $biayaLayanan;

    echo "<h3>Detail Pendaftaran</h3>";
    echo "NIM: $nim<br>";
    echo "Nama: $nama<br>";
    echo "Email: $email<br><br>";

    echo "<h3>Rincian Pembayaran</h3>";
    echo "Barang: $barang x $jumlah<br>";
    echo "Harga Barang: Rp " . number_format($harga_satuan) . " x $jumlah = Rp " . number_format($harga_total) . "<br>";
    echo "Pajak (15%): Rp " . number_format($pajak) . "<br>";
    echo "Biaya Layanan ($layanan): Rp " . number_format($biayaLayanan) . "<br>";
    echo "<b>Total Bayar: Rp " . number_format($totalBayar) . "</b>";

}
?>



</body>
</html>