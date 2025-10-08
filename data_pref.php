<?php
include '../includes/config.php';
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged']!==true) {
    header('Location: login.php'); exit;
}
?>
<?php include '../includes/header.php'; ?>
<h3>Data Preferensi</h3>
<p><a class="btn btn-success mb-2" href="tambah_gejala.php">Tambah Pref</a></p>
<table class="table table-striped">
<tr><th>ID</th><th>Code</th><th>Nama</th><th>Deskripsi</th></tr>
<?php
$res = $koneksi->query("SELECT * FROM pref ORDER BY id");
while ($row = $res->fetch_assoc()) {
    echo '<tr><td>'.$row['id'].'</td><td>'.$row['code'].'</td><td>'.htmlspecialchars($row['name']).'</td><td>'.htmlspecialchars($row['description']).'</td></tr>';
}
?>
</table>
<?php include '../includes/footer.php'; ?>