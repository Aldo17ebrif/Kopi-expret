<?php
include '../includes/config.php';
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged']!==true) { header('Location: login.php'); exit; }
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $code = $koneksi->real_escape_string($_POST['code']);
    $name = $koneksi->real_escape_string($_POST['name']);
    $req = $koneksi->real_escape_string($_POST['required_prefs']); // csv of pref ids
    $conf = floatval($_POST['confidence']);
    $kopi_id = intval($_POST['kopi_id']);
    $koneksi->query("INSERT INTO rule_base (code,name,required_prefs,confidence,kopi_id) VALUES ('$code','$name','$req',$conf,$kopi_id)");
    $msg='Disimpan';
}
$prefList = $koneksi->query("SELECT id,code,name FROM pref ORDER BY id");
$kopiList = $koneksi->query("SELECT id,code,name FROM kopi ORDER BY id");
include '../includes/header.php';
?>
<h3>Tambah Rule</h3>
<?php if($msg) echo '<div class="alert alert-success">'.htmlspecialchars($msg).'</div>'; ?>
<form method="post">
  <div class="mb-3"><label>Code</label><input class="form-control" name="code"></div>
  <div class="mb-3"><label>Nama Rule</label><input class="form-control" name="name"></div>
  <div class="mb-3"><label>Required Prefs (pilih beberapa lalu copy id jadi CSV)</label>
    <div>
    <?php while($p=$prefList->fetch_assoc()) echo '<span class="badge bg-secondary me-1">'.$p['id'].' - '.htmlspecialchars($p['name']).'</span>'; ?>
    </div>
    <input class="form-control mt-2" name="required_prefs" placeholder="contoh: 1,4,7">
  </div>
  <div class="mb-3"><label>Confidence (0.0 - 1.0)</label><input class="form-control" name="confidence" value="0.90"></div>
  <div class="mb-3"><label>Kopi (pilih id)</label>
    <select class="form-select" name="kopi_id">
    <?php while($k=$kopiList->fetch_assoc()) echo '<option value="'.$k['id'].'">'.$k['id'].' - '.htmlspecialchars($k['name']).'</option>'; ?>
    </select>
  </div>
  <button class="btn btn-primary">Simpan Rule</button>
</form>
<?php include '../includes/footer.php'; ?>