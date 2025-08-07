<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Ujian Online</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="mulai_ujian.php">Mulai Ujian</a></li>
                <li class="nav-item"><a class="nav-link" href="hasil_ujian.php">Hasil Ujian</a></li>
                <li class="nav-item"><a class="nav-link" href="panduan.php">Panduan</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
    <div class="alert alert-success">
        Selamat datang, <strong><?= htmlspecialchars($user['nama']) ?></strong>! Anda login sebagai <strong>Siswa</strong>.
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Mulai Ujian</h5>
                    <p class="card-text">Kerjakan ujian sesuai jadwal dan petunjuk guru.</p>
                    <a href="mulai_ujian.php" class="btn btn-primary w-100">Masuk Ujian</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Hasil Ujian</h5>
                    <p class="card-text">Lihat nilai dan progres ujian Anda.</p>
                    <a href="hasil_ujian.php" class="btn btn-success w-100">Lihat Nilai</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Panduan Ujian</h5>
                    <p class="card-text">Baca petunjuk agar tidak salah langkah saat ujian.</p>
                    <a href="panduan.php" class="btn btn-secondary w-100">Baca Panduan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center mt-5 mb-4 text-muted">
    <small>&copy; <?= date('Y') ?> Aplikasi Ujian Online | SMK Negeri Contoh</small>
</footer>

</body>
</html>
