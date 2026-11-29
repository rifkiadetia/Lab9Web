<?php
require_once __DIR__ . '/helpers.php';
echo formatRupiah(150000) . "<br>";
echo e('<script>alert("uji")</script>') . "<br>";
echo "Diskon 10%: " . formatRupiah(hitungDiskon(200000)) . "<br>";
echo "Diskon 15%: " . formatRupiah(hitungDiskon(200000, 15)) . "<br>";
echo "37 C = " . konversiCelciusKeFahrenheit(37) . " F<br>";
echo "Nilai 78 = " . tentukanStatusNilai(78) . "<br>";
echo "Total 3 x 25000 = " . formatRupiah(hitungTotal(25000, 3)) . "<br>";
