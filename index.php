<?php
require_once "mahasiswa.php";
require_once "beasiswa.php";
require_once "kelas.php";

$mhs1 = new MhsBeasiswa(1, "jewifhuwie", "2086012510001", "IMT", "1@gmail.com", "1.png", 3.5, "Gold");

$mhs2 = new MhsBeasiswa();
$mhs2->setId(2);
$mhs2->setNama("Vallerio Rayford Phoatmojo");
$mhs2->setNim("0806022410006");
$mhs2->setjurusan("IMT");
$mhs2->setEmail("valleriorayfored36@gmail.com");
$mhs2->setFoto("gantengkiwkiw.png");
$mhs2->setIpk(3.94);
$mhs2->setJenisBeasiswa("Ruby");

$kelas1 = new kelas("507", $mhs1);
$kelas2 = new kelas("605", $mhs2);

$kelas1->tampilkanKelas();
$kelas2->tampilkanKelas();
?>