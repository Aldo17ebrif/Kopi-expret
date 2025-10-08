<?php
include '../includes/config.php';
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged']!==true) {
    header('Location: login.php'); exit;
}
?>
<?php include '../includes/header.php'; ?>
<h3>Rule Base</h3>
<p><a class="btn btn-success mb-2" href="tambah_rule.php">Tambah Rule</a></p>
<table class="table table-sm table-bordered">
<tr><th>ID</th><th>Code</th><th>Nama Rule</th><th>Required Prefs</th><th>Confidence</th><th>Kopi</th></tr>
<?php
$res = $koneksi->query("SELECT r.id,r.code,r.name,r.required_prefs,r.confidence,k.name as kopi_name FROM rule_base r JOIN kopi k ON r.kopi_id=k.id ORDER BY r.id");
while ($row = $res->fetch_assoc()) {
    echo '<tr><td>'.$row['id'].'</td><td>'.$row['code'].'</td><td>'.htmlspecialchars($row['name']).'</td><td>'.htmlspecialchars($row['required_prefs']).'</td><td>'.htmlspecialchars($row['confidence']).'</td><td>'.htmlspecialchars($row['kopi_name']).'</td></tr>';
}
?>
</table>
<?php include '../includes/footer.php'; ?>