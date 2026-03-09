<?php

include "Mahasiswa.php";

// mahasiswa 1
$mahasiswa1 = new Mahasiswa();
$mahasiswa1->setData("A11.2024.00012", "Dinitria", "Teknik Informatika");

// mahasiswa 2
$mahasiswa2 = new Mahasiswa();
$mahasiswa2->setData("A11.2024.00013", "Carvin", "Sistem Informasi");

// mahasiswa 3
$mahasiswa3 = new Mahasiswa();
$mahasiswa3->setData("A11.2024.00014", "Hagre", "Teknik Informatika");

echo "<h2>Data Mahasiswa</h2>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

?>