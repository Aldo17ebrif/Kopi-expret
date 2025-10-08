<?php
session_start();
include '../includes/config.php';

// Cek login admin
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
  <h3 class="mb-3">Admin Dashboard</h3>

  <div class="row">
    <!-- Kolom Kiri: Manajemen -->
    <div class="col-md-4 mb-3">
      <div class="card p-3 shadow-sm">
        <h5>Manajemen</h5>
        <ul>
          <li><a href="data_pref.php">Data Preferensi (pref)</a></li>
          <li><a href="data_kopi.php">Data Kopi</a></li>
          <li><a href="data_rule.php">Rule Base</a></li>
        </ul>
      </div>
    </div>

    <!-- Kolom Kanan: Statistik -->
    <div class="col-md-8 mb-3">
      <div class="card p-3 shadow-sm">
        <h5>Statistik Singkat</h5>
        <?php
        $r = $koneksi->query("SELECT COUNT(*) as c FROM konsultasi")->fetch_assoc();
        echo '<p>Total konsultasi: <b>' . intval($r['c']) . '</b></p>';
        ?>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>