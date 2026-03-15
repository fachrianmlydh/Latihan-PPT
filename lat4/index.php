<?php
include "Mahasiswa.php";
include "MahasiswaTransfer.php";
include "MataKuliah.php";

$matkul1 = new MataKuliah();
$matkul2 = new MataKuliah();

$daftar_nilai = [
    "1" => ["sks" => 2, "nilai" => "A"],
    "2" => ["sks" => 3, "nilai" => "B"],
    "3" => ["sks" => 2, "nilai" => "C"]
];

$mahasiswa1 = new MahasiswaTransfer($daftar_nilai);

$matkul1 -> setData("A11.12345", "Pemrograman Berbasis Web");
$matkul2 -> setData("A11.12346", "Pemrograman Web Lanjut");

$mahasiswa1 -> setData("A11.2024.15576", "Fachrian M", [$matkul1, $matkul2], "2005-12-22");

echo "<pre>";
print_r($mahasiswa1 -> getData());
echo "</pre>";
?>