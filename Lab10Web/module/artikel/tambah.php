<?php
require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $kategori === "" || $isi === "") {
        $pesan = "Semua field wajib diisi.";
    } else {
        try {
            $db = new Database();
            $db->insertArticle($judul, $kategori, $isi);
            header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Artikel berhasil ditambahkan."));
            exit;
        } catch (Throwable $e) {
            $pesan = "Gagal menyimpan artikel. Periksa koneksi database.";
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $_POST["judul"] ?? "");
$form->addField("kategori", "Kategori", "select", [
    "Pemrograman" => "Pemrograman",
    "Teknologi" => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Umum" => "Umum"
], true, $_POST["kategori"] ?? "");
$form->addField("isi", "Isi Artikel", "textarea", [], true, $_POST["isi"] ?? "");
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan): ?><div class="alert"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="/Lab10Web/artikel/index">Kembali ke daftar artikel</a></p>
