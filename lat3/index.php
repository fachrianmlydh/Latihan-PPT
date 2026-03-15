<?php
include "Mahasiswa.php";
include "MataKuliah.php";

$mahasiswa_1 = new Mahasiswa();
$matkul_1 = new MataKuliah();
$matkul_2 = new MataKuliah();

$matkul_1->setData("A11.15576", "Pemrograman Web");
$matkul_2->setData("A11.15577", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.2024.15576", "Fachrian M", [$matkul_1, $matkul_2], "2005-12-22");

echo "<pre>";
echo "Umur dihitung dengan Method : <br>";
print_r($mahasiswa_1->getData()[4]);
echo "<br> <br>";
echo "Nilai Umur diberi secara langsung : <br>";
$mahasiswa_1->umur = 100;
print_r($mahasiswa_1->umur);
echo "</pre>";
