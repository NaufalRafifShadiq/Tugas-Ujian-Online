<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<h2>Dashboard Admin</h2>
<ul>
    <li><a href="kelola_soal.php">Kelola Soal</a></li>
    <li><a href="pengaturan.php">Pengaturan Test</a></li>
    <li><a href="daftar_user.php">Daftar User</a></li>
    <li><a href="hasil_ujian.php">Hasil Ujian</a></li>
    <li><a href="panduan.php">Panduan Ujian</a></li>
    <li><a href="../auth/logout.php">Logout</a></li>
</ul>
