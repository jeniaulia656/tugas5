<?php
// Fungsi untuk menghitung volume balok
function hitungVolumeBalok($panjang, $lebar, $tinggi) {
    return $panjang * $lebar * $tinggi;
}

// Contoh nilai
$panjang = 10;
$lebar = 5;
$tinggi = 4;

// Hitung volume
$volume = hitungVolumeBalok($panjang, $lebar, $tinggi);

// Tampilkan hasil
echo "Panjang: $panjang <br>";
echo "Lebar: $lebar <br>";
echo "Tinggi: $tinggi <br>";
echo "Volume Balok: $volume";
?>
