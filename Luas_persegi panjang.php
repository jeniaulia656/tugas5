<?php
// Fungsi menghitung luas persegi panjang
function hitungLuasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}

// Contoh nilai
$panjang = 10;
$lebar = 5;

// Hitung luas
$luas = hitungLuasPersegiPanjang($panjang, $lebar);

// Tampilkan hasil
echo "Panjang: $panjang <br>";
echo "Lebar: $lebar <br>";
echo "Luas Persegi Panjang: $luas";
?>
