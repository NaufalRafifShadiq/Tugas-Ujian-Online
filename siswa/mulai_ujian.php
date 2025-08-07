<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'siswa') {
    header('Location: ../auth/login.php');
    exit;
}

$current = isset($_GET['no']) ? (int)$_GET['no'] : 1;
$offset = $current - 1;

// Ambil soal saat ini
$soalQuery = mysqli_query($conn, "SELECT * FROM soal LIMIT $offset,1");
$soal = mysqli_fetch_assoc($soalQuery);

// Hitung jumlah total soal
$totalSoal = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM soal"));

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_soal = $_POST['id_soal'];
    $jawaban = $_POST['jawaban'];

    $_SESSION['jawaban'][$id_soal] = $jawaban;

    if ($current >= $totalSoal) {
        // Hitung skor
        $benar = 0;
        foreach ($_SESSION['jawaban'] as $id => $jawab) {
            $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT jawaban FROM soal WHERE id=$id"));
            if (strtoupper($cek['jawaban']) == strtoupper($jawab)) {
                $benar++;
            }
        }
        $nilai = ($benar / $totalSoal) * 100;
        $nama = $_SESSION['user']['nama'];

        // Simpan ke hasil_ujian
        mysqli_query($conn, "INSERT INTO hasil_ujian (nama, nilai) VALUES ('$nama', '$nilai')");

        // Kosongkan session jawaban
        unset($_SESSION['jawaban']);

        echo "<div class='container mt-5'><div class='alert alert-success'>Ujian selesai! Nilai Anda: <strong>$nilai</strong></div></div>";
        exit;
    } else {
        header("Location: mulai_ujian.php?no=" . ($current + 1));
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ujian - Soal <?= $current ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h4>Soal <?= $current ?> dari <?= $totalSoal ?></h4>
    <div class="card mt-3 shadow-sm">
        <div class="card-body">
            <form method="POST">
                <p><strong><?= $soal['soal'] ?></strong></p>
                <input type="hidden" name="id_soal" value="<?= $soal['id'] ?>">

                <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jawaban" value="<?= strtoupper($opt) ?>" required>
                        <label class="form-check-label">
                            <?= strtoupper($opt) ?>. <?= $soal["pilihan_$opt"] ?>
                        </label>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-primary mt-4">
                    <?= ($current >= $totalSoal) ? 'Selesai' : 'Selanjutnya'; ?>
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
