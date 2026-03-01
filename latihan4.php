<?php
$a = 3;
$b = 5;

echo "<h1>Operator Perbandingan & Logika</h1>";

echo "a = $a <br>";
echo "b = $b <br>";

// Operator Perbandingan
echo "a == b : " . var_export($a == $b, true) . "<br>";
echo "a != b : " . var_export($a != $b, true) . "<br>";
echo "a > b  : " . var_export($a > $b, true) . "<br>";
echo "a < b  : " . var_export($a < $b, true) . "<br>";

// Operator Logika
echo "(a != b) && (a < b) : " . var_export(($a != $b) && ($a < b), true) . "<br>";
echo "(a != b) || (a < b) : " . var_export(($a != $b) || ($a < b), true) . "<br>";
?>