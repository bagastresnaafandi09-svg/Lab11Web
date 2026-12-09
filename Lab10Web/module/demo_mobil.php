<?php
require_once __DIR__ . '/../class/Mobil.php';
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<h2>Demo Class dan Object Mobil</h2>
<h3>Mobil pertama</h3>
<?php $mobilA->tampilkanInfo(); ?>
<?php $mobilA->gantiWarna("Merah"); ?>
<h3>Mobil pertama setelah ganti warna</h3>
<?php $mobilA->tampilkanInfo(); ?>
<h3>Mobil kedua</h3>
<?php $mobilB->tampilkanInfo(); ?>
