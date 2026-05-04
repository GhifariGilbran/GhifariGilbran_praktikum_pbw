<!DOCTYPE html>
<html>
<head>
    <title>Diskon UKT</title>
</head>
<body>

<h2>Form Pembayaran UKT</h2>

<form method="post" action="">
    NPM: <input type="text" name="npm"><br><br>
    Nama: <input type="text" name="nama"><br><br>
    Prodi: <input type="text" name="prodi"><br><br>
    Semester: <input type="number" name="semester"><br><br>
    Biaya UKT: <input type="number" name="ukt"><br><br>
    <input type="submit" name="hitung" value="Hitung">
</form>

<?php
if (isset($_POST['hitung'])) {
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $semester = $_POST['semester'];
    $ukt = $_POST['ukt'];

    $diskon = 0;

    if ($ukt >= 5000000) {
        $diskon = 10;
    }

    if ($ukt >= 5000000 && $semester > 8) {
        $diskon = 15;
    }

    $potongan = ($diskon / 100) * $ukt;
    $bayar = $ukt - $potongan;

    echo "<h3>Output:</h3>";
    echo "NPM: $npm <br>";
    echo "Nama: $nama <br>";
    echo "Prodi: $prodi <br>";
    echo "Semester: $semester <br>";
    echo "Biaya UKT: Rp. " . number_format($ukt, 0, ',', '.') . "<br>";
    echo "Diskon: $diskon% <br>";
    echo "Yang harus dibayar: Rp. " . number_format($bayar, 0, ',', '.');
}
?>


<?php

$barang = [
    "Barang A" => 100000,
    "Barang B" => 50000
];

$pajakPersen = 0.15;

$layanan = "otomatis";

if ($layanan == "reguler") {
    $biayaLayanan = 10000;
} elseif ($layanan == "otomatis") {
    $biayaLayanan = 25000;
} else {
    $biayaLayanan = 0;
}

$totalBarang = 0;
$totalPajak = 0;

foreach ($barang as $nama => $harga) {
    
    $pajak = $harga * $pajakPersen;
    
    $totalBarang += $harga;
    $totalPajak += $pajak;

    echo "Nama Barang: $nama <br>";
    echo "Harga: Rp $harga <br>";
    echo "Pajak (15%): Rp $pajak <br><br>";
}

$totalBayar = $totalBarang + $totalPajak + $biayaLayanan;

echo "Total Harga Barang: Rp $totalBarang <br>";
echo "Total Pajak: Rp $totalPajak <br>";
echo "Biaya Layanan ($layanan): Rp $biayaLayanan <br>";
echo "<b>Total Bayar: Rp $totalBayar</b>";

?>


</body>
</html>