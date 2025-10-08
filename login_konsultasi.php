<?php include 'includes/header.php'; ?>
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['nama'] = $_POST['nama'];
    $_SESSION['jenis_kelamin'] = $_POST['jenis_kelamin'];
    $_SESSION['umur'] = $_POST['umur'];

    header("Location: konsultasi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Konsultasi | Kopi Expert</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f3f2ee;
      font-family: 'Poppins', sans-serif;
    }
    .login-box {
      max-width: 500px;
      margin: 100px auto;
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .btn-custom {
      background-color: #a74300ff;
      color: white;
    }
    .btn-custom:hover {
      background-color: #be5006ff;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h3 class="text-center mb-4">Masuk untuk Konsultasi</h3>
    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki" required>
          <label class="form-check-label">Laki-laki</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan" required>
          <label class="form-check-label">Perempuan</label>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Umur</label>
        <input type="number" name="umur" class="form-control" min="10" max="100" required>
      </div>

      <button type="submit" class="btn btn-custom w-100 mt-3">Mulai Konsultasi</button>
    </form>
  </div>
</body>
</html>