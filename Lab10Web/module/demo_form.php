<?php
require_once __DIR__ . '/../class/Form.php';
$form = new Form("", "Kirim Form");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"]);
$form->addField("hobi", "Hobi", "checkbox", ["membaca" => "Membaca", "coding" => "Coding", "musik" => "Musik"]);
$form->addField("alamat", "Alamat", "textarea");
?>
<h2>Demo Class Form Dinamis</h2>
<?php $form->displayForm(); ?>
