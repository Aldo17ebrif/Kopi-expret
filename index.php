<?php include 'includes/header.php'; ?>

<div class="text-center my-5">
  <h1 class="fw-bold">☕ Sistem Pakar Rekomendasi Minuman Kopi</h1>
  <p class="lead text-muted">Berbasis Website Menggunakan Metode Forward Chaining</p>
  <a class="btn btn-primary btn-lg px-4 me-2 mt-3" href="login_konsultasi.php">Mulai Konsultasi</a>
  <a class="btn btn-outline-secondary btn-lg px-4 mt-3" href="about.php">Tentang Sistem</a>
</div>

<hr class="my-5">

<h3 class="mb-4 text-center">Rekomendasi Kopi Unggulan</h3>
<div class="row row-cols-1 row-cols-md-3 g-4">
<?php
require_once 'includes/config.php'; // Pastikan variabel $koneksi ada
$res = $koneksi->query("SELECT id, name, description FROM kopi LIMIT 6");
while ($row = $res->fetch_assoc()) {
    echo '<div class="col">';
    echo '  <div class="card h-100 shadow-sm border-0">';
    echo '    <div class="card-body">';
    echo '      <h5 class="card-title">'.htmlspecialchars($row['name']).'</h5>';
    echo '      <p class="card-text text-muted">'.htmlspecialchars(substr($row['description'],0,120)).'...</p>';
    echo '    </div>';
    echo '    <div class="card-footer bg-white border-top-0">';
    echo '      <a href="konsultasi.php" class="btn btn-sm btn-outline-primary">Coba Sekarang</a>';
    echo '    </div>';
    echo '  </div>';
    echo '</div>';
}
?>
</div>

<?php include 'includes/footer.php'; ?>
