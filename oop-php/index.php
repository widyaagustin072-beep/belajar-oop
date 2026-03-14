<?php
include "Mahasiswa.php";

echo "<b> Latihan 1 (Pakai getData): </b>: <br>";

//data 1
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI -> setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
print_r ($mahasiswaTI -> getData());
echo "<br><br>";

//data 2
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI -> setData('A12.2000.0001', 'Junior', 'Sistem Informasi' );
print_r ($mahasiswaSI -> getData());
echo "<br><br>";

//data 3
$mahasiswaTI2 = new Mahasiswa();
$mahasiswaTI2 -> setData('A11.2024.15674', 'Agustin Widya', 'Teknik Informatika');
print_r ($mahasiswaTI -> getData());
echo "<br><br>";

echo "Data Mahasiswa: <br>";
    $mahasiswaTI -> cetakData();
    $mahasiswaSI -> cetakData();

