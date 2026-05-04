<h3>2. Genap - For Loop</h3>
<form method="POST">
    Batas akhir: <input type="number" name="batas" value="10"><br><br>
    <input type="submit" name="submit_genap" value="Cetak Genap">
</form>
<hr>

<?php
if(isset($_POST['submit_genap'])) {
    $batas = (int)$_POST['batas'];
    echo "<h4>Bilangan Genap 2 - $batas :</h4>";
    
    for($i=2; $i<=$batas; $i=$i+2) {
        echo "$i ";
    }
}
?>