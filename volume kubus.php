<?php
// Fungsi untuk menghitung volume kubus
function hitungVolumeKubus($sisi) {
    return pow($sisi, 3);
}

// Contoh penggunaan
$sisi = 5; // Ubah nilai ini sesuai kebutuhan
$volume = hitungVolumeKubus($sisi);

echo "Volume kubus dengan sisi $sisi adalah $volume";
?>
