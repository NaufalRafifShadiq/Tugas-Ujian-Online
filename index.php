<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Beranda - Ujian Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Ujian Online</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="auth/register.php">Registrasi</a></li>
        <li class="nav-item"><a class="nav-link" href="profil_sekolah.php">Profil Sekolah</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/panduan.php">Panduan</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="container mt-5">
  <div class="row justify-content-center text-center">
    <div class="col-md-8">
      <h1 class="display-5 fw-bold">Selamat Datang di Aplikasi Ujian Online</h1>
      <p class="lead mt-3">Platform sederhana dan efisien untuk mengelola ujian sekolah berbasis web.</p>
      <div class="mt-4">
        <a href="auth/login.php" class="btn btn-primary btn-lg me-2">Login</a>
        <a href="auth/register.php" class="btn btn-outline-secondary btn-lg">Registrasi</a>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="mt-5 py-4 bg-white border-top text-center text-muted">
  <small>&copy; <?= date('Y'); ?> Aplikasi Ujian Online | SMK Negeri 2 Padang</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
