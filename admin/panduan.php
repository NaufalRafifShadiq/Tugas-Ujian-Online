<!DOCTYPE html>
<html>
<head>
    <title>Panduan Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Ujian Online</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../auth/login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="../auth/register.php">Registrasi</a></li>
                <li class="nav-item"><a class="nav-link" href="../profil_sekolah.php">Profil Sekolah</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Panduan</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Panduan Content -->
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">Panduan Ujian Online</h4>
        </div>
        <div class="card-body">
            <ol class="list-group list-group-numbered">
                <li class="list-group-item">Login menggunakan akun siswa yang telah terdaftar.</li>
                <li class="list-group-item">Pastikan koneksi internet stabil sebelum memulai ujian.</li>
                <li class="list-group-item">Klik menu <strong>"Mulai Ujian"</strong> untuk memulai tes.</li>
                <li class="list-group-item">Jawablah setiap soal dengan teliti. Ketik atau pilih jawaban yang benar.</li>
                <li class="list-group-item">Setelah semua soal dijawab, klik tombol <strong>"Selesai"</strong> untuk mengumpulkan jawaban.</li>
                <li class="list-group-item">Hasil ujian dapat dilihat di menu <strong>"Hasil Ujian"</strong>.</li>
                <li class="list-group-item">Jika ada kendala, silakan hubungi guru atau admin sekolah.</li>
            </ol>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center mt-5 mb-3 text-muted">
    <small>&copy; <?= date('Y'); ?> Aplikasi Ujian Online | SMK Negeri Contoh</small>
</footer>

</body>
</html>
