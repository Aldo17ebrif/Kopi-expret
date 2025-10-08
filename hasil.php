<?php
session_start();
include 'includes/config.php';
include 'includes/ForwardChaining.php';

// Collect selected preferences: posted as pref_{id} = 1 or 0
$selected = array();
foreach ($_POST as $k=>$v) {
    if (preg_match('/^pref_(\d+)$/', $k, $m)) {
        if (intval($v) === 1) $selected[] = intval($m[1]);
    }
}

if (count($selected) === 0) {
    $_SESSION['flash'] = 'Anda belum memilih preferensi apapun.';
    header('Location: konsultasi.php'); exit;
}

$results = infer_recommendations($koneksi, $selected, 0.01);

// save record
try {
    $stmt = $koneksi->prepare("INSERT INTO konsultasi (session_token, user_name, selected_prefs, recommended) VALUES (?, ?, ?, ?)");
    $token = bin2hex(random_bytes(8));
    $usern = $_SESSION['nama'] ?? 'guest';
    $selected_csv = implode(',', $selected);
    $recommended_json = json_encode(array_keys($results));
    $stmt->bind_param('ssss', $token, $usern, $selected_csv, $recommended_json);
    $stmt->execute();
} catch(Exception $e){}

arsort($results);
$top = array_slice($results,0,3,true);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" /><meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Hasil Rekomendasi — Kopi Expert</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/konsultasi.css">
</head>
<body class="bg-dark text-light">
<div class="container py-5">
  <div class="card p-4" style="background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.2));">
    <h4>Hasil Rekomendasi — Top 3</h4>
    <p class="small text-muted">Berdasarkan preferensi Anda, berikut 3 kopi yang paling sesuai (peringkat berdasarkan persentase kesesuaian).</p>

    <?php if(empty($top)): ?>
      <div class="alert alert-warning">Maaf, tidak ada rekomendasi yang cocok. Coba ubah preferensi Anda.</div>
    <?php else: $rank=1; foreach($top as $kid=>$meta): 
        $kid = intval($kid);
        $q = $koneksi->query("SELECT name, description FROM kopi WHERE id=$kid");
        $kop = $q->fetch_assoc();
        $score = isset($meta['score']) ? round($meta['score']*100,1) : 0;
    ?>
      <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center">
          <div><h5 class="mb-0"><?=htmlspecialchars($kop['name'])?></h5><small class="text-muted"><?=htmlspecialchars($kop['description'])?></small></div>
          <div style="min-width:180px;">
            <div class="small text-muted text-end">Kesesuaian: <?=$score?>%</div>
            <div class="progress mt-1" style="height:12px;">
              <div class="progress-bar" role="progressbar" style="width:<?=$score?>%"><?=$score?>%</div>
            </div>
          </div>
        </div>
      </div>
    <?php $rank++; endforeach; endif; ?>

    <div class="mt-4 d-flex justify-content-between">
      <a href="konsultasi.php" class="btn btn-warning text-dark">Ulangi Konsultasi</a>
      <a href="menu_kopi.php" class="btn btn-warning text-dark">Lihat Menu Kopi</a>
    </div>
  </div>
</div>
</body>
</html>
