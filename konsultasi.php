<?php include 'includes/header.php'; ?>
<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header("Location: login_konsultasi.php");
    exit;
}
include 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Konsultasi — Kopi Expert</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/konsultasi.css">
</head> 
<body class="bg-dark text-light">

<div class="vh-100 d-flex align-items-center justify-content-center">
  <div class="card konsultasi-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h5 class="mb-0">☕ Konsultasi Preferensi Kopi</h5>
        <small class="text-muted">Halo, <?=htmlspecialchars($_SESSION['nama'])?> — isi jawaban sesuai selera</small>
      </div>
      <div style="min-width:220px;">
        <div class="small text-muted text-end" id="questionInfo">Pertanyaan ke 1 dari 20</div>
        <div class="progress mt-1" style="height:10px;">
          <div id="progressBar" class="progress-bar" role="progressbar" style="width:0%"></div>
        </div>
      </div>
    </div>

    <form id="konsultasiForm" method="post" action="hasil.php">
      <!-- Questions will be rendered by JS -->
      <div id="questionsRoot"></div>

      <div class="d-flex justify-content-between mt-4">
        <button type="button" id="prevBtn" class="btn btn-warning text-dark" disabled>← Kembali</button>
        <div>
          <button type="button" id="nextBtn" class="btn btn-warning text-dark">Lanjut →</button>
          <button type="submit" id="submitBtn" class="btn btn-success d-none">Lihat Hasil</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/konsultasi.js"></script>
</body>
</html>
