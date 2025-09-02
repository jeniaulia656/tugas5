<?php
// Fungsi untuk menghitung luas persegi
function hitungLuasPersegi($sisi) {
    return $sisi * $sisi;
}

// Fungsi untuk menghitung keliling persegi
function hitungKelilingPersegi($sisi) {
    return 4 * $sisi;
}

// Contoh penggunaan
$sisi = 5;

$luas = hitungLuasPersegi($sisi);
$keliling = hitungKelilingPersegi($sisi);

// Output hasil
echo "Sisi persegi: $sisi<br>";
echo "Luas persegi: $luas<br>";
echo "Keliling persegi: $keliling<br>";
?>
