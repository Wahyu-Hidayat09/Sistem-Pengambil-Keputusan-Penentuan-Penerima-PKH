<?php
session_start();
if (!isset($_SESSION['username'])) header("location:index.php");
include "db.php";

// Ambil jumlah alternatif
$jml_alternatif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_alternatif"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard SPK SMART</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fa; /* Latar belakang asli tetap dipertahankan */
    margin: 0;
    min-height: 100vh;
}

.navbar {
    background: linear-gradient(90deg, #5a67d8, #6b46c1);
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    padding: 0.8rem 1rem; /* Padding navbar disesuaikan untuk logo besar */
}

/* PERBAIKAN UKURAN LOGO */
.navbar-brand img {
    width: 75px; /* Ukuran diperbesar dari 50 ke 75 */
    height: auto;
    filter: drop-shadow(0px 0px 3px rgba(255,255,255,0.8));
    transition: transform 0.3s ease;
}

.navbar-brand:hover img {
    transform: scale(1.05);
}

.navbar .btn-light {
    background: rgba(255,255,255,0.9);
    color: #333;
    margin-left: 5px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.navbar .btn-light:hover, .navbar .btn-light.active {
    background: #fff;
    transform: translateY(-2px);
    color: #5a67d8;
}

.card-dashboard {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    padding: 3rem 2rem;
    border: 1px solid rgba(0,0,0,0.05);
    margin-top: 2rem;
}

.card-dashboard:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.card-dashboard h3 {
    font-size: 4rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.card-dashboard p {
    font-size: 1.4rem;
    font-weight: 600;
    color: #6c757d;
}

.card-icon {
    font-size: 5rem;
    margin-bottom: 1rem;
    color: #5a67d8;
}

.container {
    margin-top: 5rem;
}

.welcome-section {
    color: #333;
    margin-bottom: 3rem;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php" style="font-size: 1.4rem;">
        <img src="logo-agam.png" alt="Logo Agam" class="d-inline-block align-text-top me-3">
        KECAMATAN BASO
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <div class="d-flex ms-auto gap-2">
        <a class="btn btn-light btn-sm active" href="dashboard.php">Dashboard</a>
        <a class="btn btn-light btn-sm" href="kriteria.php">Kriteria</a>
        <a class="btn btn-light btn-sm" href="alternatif.php">Alternatif</a>
        <a class="btn btn-light btn-sm" href="perhitungan.php">Perhitungan</a>
        <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container">
  <div class="row justify-content-center text-center">
    <div class="col-md-10 welcome-section">
        <h2 class="fw-bold">Selamat Datang, Admin!</h2>
        <p class="text-muted">Sistem Pendukung Keputusan Penentuan Penerima Bantuan PKH Metode SMART</p>
    </div>

    <div class="col-md-4">
      <div class="card-dashboard text-success">
        <div class="card-icon"><i class="fas fa-users"></i></div>
        <h3><?= $jml_alternatif; ?></h3>
        <p>Total Alternatif</p>
        <a href="alternatif.php" class="btn btn-outline-success btn-sm mt-3">Lihat Data</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>