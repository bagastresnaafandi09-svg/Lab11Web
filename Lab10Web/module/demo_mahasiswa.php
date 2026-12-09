<?php
require_once __DIR__ . '/../class/Mahasiswa.php';
$m1 = new Mahasiswa("312510486", "Bagas Tresna Afandi", "Teknik Informatika");
$m2 = new Mahasiswa("312510487", "Andi", "Sistem Informasi");
$m3 = new Mahasiswa("312510488", "Budi", "Manajemen Informatika");
?>
<h2>Demo Class Mahasiswa</h2>
<?php
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
?>
