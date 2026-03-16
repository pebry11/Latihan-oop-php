<?php
include "Mahasiswa.php";

$mahasiswa1 = new Mahasiswa();
$mahasiswa1->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');

$mahasiswa2 = new Mahasiswa();
$mahasiswa2->setData('A12.2000.00001', 'Junior', 'Sistem Informasi');

echo "<h3>Data Mahasiswa:</h3>";

$mahasiswa1->cetakData();
$mahasiswa2->cetakData();

$data1 = $mahasiswa1->getData();
$data2 = $mahasiswa2->getData();