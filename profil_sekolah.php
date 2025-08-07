<!DOCTYPE html>
<html>
<head>
    <title>Profil Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Ujian Online</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="auth/register.php">Registrasi</a></li>
                <li class="nav-item"><a class="nav-link active" href="profil_sekolah.php">Profil Sekolah</a></li>
                <li class="nav-item"><a class="nav-link" href="admin/panduan.php">Panduan</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">Profil Sekolah</h4>
        </div>
        <div class="card-body">
            <p><strong>Nama Sekolah:</strong> SMK Negeri 2 Padang</p>
            <p><strong>Alamat:</strong> Jl Simpang Haru. Pendidikan No. 1, Kota Padang</p>
            <p><strong>Email:</strong> info@smk2padang.sch.id</p>
            <p><strong>Telepon:</strong> (021) 123-4567</p>
            <p><strong>Akreditasi:</strong> A</p>
            <p><strong>Deskripsi:</strong> SMK Negeri 2 Padang adalah sekolah kejuruan unggulan yang fokus pada pengembangan keterampilan teknologi dan keahlian berbasis Online.</p>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center mt-5 mb-3 text-muted">
    <small>&copy; <?= date('Y'); ?> SMK Negeri 2 Padang</small>
</footer>

</body>
</html>
