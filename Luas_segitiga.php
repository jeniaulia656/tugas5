<?php
// Fungsi untuk menghitung luas segitiga
function hitungLuasSegitiga($alas, $tinggi) {
    return ($alas * $tinggi) / 2;
}

// Contoh penggunaan
$alas = 10;
$tinggi = 5;

$luas = hitungLuasSegitiga($alas, $tinggi);

// Output hasil
echo "Alas segitiga: $alas<br>";
echo "Tinggi segitiga: $tinggi<br>";
echo "Luas segitiga: $luas<br>";
?>
