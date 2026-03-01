<?php
echo "<h3>Hasil Perhitungan Bangun Datar</h3>";

// 1. Segitiga Siku-siku (alas, tinggi)
$alas = 6; $tinggi = 8;
$miring = sqrt(pow($alas, 2) + pow($tinggi, 2)); // Rumus Pythagoras
$luas_segitiga = 0.5 * $alas * $tinggi;
$keliling_segitiga = $alas + $tinggi + $miring;

echo "<b>Segitiga Siku-siku (a=$alas, t=$tinggi):</b><br>";
echo "Luas: $luas_segitiga | Keliling: $keliling_segitiga <br><br>";

// 2. Persegi (sisi)
$sisi = 5;
$luas_persegi = $sisi * $sisi;
$keliling_persegi = 4 * $sisi;

echo "<b>Persegi (s=$sisi):</b><br>";
echo "Luas: $luas_persegi | Keliling: $keliling_persegi <br><br>";

// 3. Persegi Panjang (panjang, lebar)
$p = 10; $l = 4;
$luas_pp = $p * $l;
$keliling_pp = 2 * ($p + $l);

echo "<b>Persegi Panjang (p=$p, l=$l):</b><br>";
echo "Luas: $luas_pp | Keliling: $keliling_pp <br><br>";

// 4. Lingkaran (jari-jari)
$r = 7;
$luas_lingkaran = pi() * pow($r, 2);
$keliling_lingkaran = 2 * pi() * $r;

echo "<b>Lingkaran (r=$r):</b><br>";
echo "Luas: " . round($luas_lingkaran, 2) . " | Keliling: " . round($keliling_lingkaran, 2) . "<br>";
?>