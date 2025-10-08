<?php
include '../includes/config.php';
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged']!==true) { header('Location: login.php'); exit; }
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $code = $koneksi->real_escape_string($_POST['code']);
    $name = $koneksi->real_escape_string($_POST['name']);
    $desc = $koneksi->real_escape_string($_POST['desc']);
    $koneksi->query("INSERT INTO pref (code,name,description) VALUES ('$code','$name','$desc')");
    $msg='Disimpan';
}
include '../includes/header.php';
?>
<h3>Tambah Preferensi</h3>
<?php if($msg) echo '<div class="alert alert-success">'.htmlspecialchars($msg).'</div>'; ?>
<form method="post">
  <div class="mb-3"><label>Code</label><input class="form-control" name="code"></div>
  <div class="mb-3"><label>Nama</label><input class="form-control" name="name"></div>
  <div class="mb-3"><label>Deskripsi</label><textarea class="form-control" name="desc"></textarea></div>
  <button class="btn btn-primary">Simpan</button>
</form>
<?php include '../includes/footer.php'; ?>