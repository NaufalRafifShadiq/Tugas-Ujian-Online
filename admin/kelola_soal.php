<?php
session_start();
include '../config/db.php';
if ($_SESSION['user']['role'] != 'admin') die("Akses ditolak");

// Tampilkan dan Tambah Soal
if (isset($_POST['tambah'])) {
    $soal = $_POST['soal'];
    $jawaban = $_POST['jawaban'];
    mysqli_query($conn, "INSERT INTO soal (soal, jawaban) VALUES ('$soal', '$jawaban')");
}
?>

<form method="POST">
    <textarea name="soal" placeholder="Tulis soal di sini" required></textarea>
    <input type="text" name="jawaban" placeholder="Jawaban" required>
    <button name="tambah">Tambah</button>
</form>

<?php
$soals = mysqli_query($conn, "SELECT * FROM soal");
while ($s = mysqli_fetch_assoc($soals)) {
    echo "<p>{$s['soal']} - <b>{$s['jawaban']}</b></p>";
}
?>
