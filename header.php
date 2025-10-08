<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kopi Expert - Sistem Pakar Rekomendasi Kopi</title>
  
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="/kopi_expert_full/assets/css/style.css">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #faf7f4;
      color: #333;
    }

    nav.navbar {
      background-color: #5c3d2e;
    }

    nav.navbar a.nav-link, nav.navbar .navbar-brand {
      color: #fff !important;
      font-weight: 600;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      background-color: #fff;
    }

    .btn-primary {
      background-color: #8B4513;
      border-color: #8B4513;
    }

    .btn-primary:hover {
      background-color: #6b3210;
      border-color: #6b3210;
    }

    footer {
      background-color: #5c3d2e;
      color: #fff;
      padding: 15px 0;
      text-align: center;
      margin-top: 50px;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="/kopi_expert_full/index.php">☕ Kopi Expert</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="/kopi_expert_full/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/kopi_expert_full/konsultasi.php">Konsultasi</a></li>
          <li class="nav-item"><a class="nav-link" href="/kopi_expert_full/about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="/kopi_expert_full/menu_kopi.php">Menu Kopi</a></li>
          <li class="nav-item"><a class="nav-link" href="/kopi_expert_full/admin/login.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-5">