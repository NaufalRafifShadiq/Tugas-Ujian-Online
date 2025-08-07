<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

$nama = $_SESSION['user']['nama'];
$hasil = mysqli_query($conn, "SELECT * FROM hasil_ujian WHERE nama='$nama' ORDER BY waktu DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4">Hasil Ujian Anda</h3>

    <?php if (mysqli_num_rows($hasil) > 0): ?>
        <table class="table table-bordered table-striped shadow-sm bg-white">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Nilai</th>
                    <th>Waktu Ujian</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= $row['nilai'] ?></td>
                        <td><?= date('d-m-Y H:i:s', strtotime($row['waktu'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">Anda belum pernah mengikuti ujian.</div>
    <?php endif; ?>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>

</body>
</html>
