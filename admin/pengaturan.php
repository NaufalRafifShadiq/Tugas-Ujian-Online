<?php
session_start();
include '../config/db.php';

if (isset($_POST['buka'])) {
    mysqli_query($conn, "UPDATE setting SET ujian_aktif=1");
} elseif (isset($_POST['tutup'])) {
    mysqli_query($conn, "UPDATE setting SET ujian_aktif=0");
}
$st = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM setting"));
?>

<form method="POST">
    Status ujian: <?= $st['ujian_aktif'] ? "Aktif" : "Tidak Aktif" ?><br>
    <button name="buka">Buka Ujian</button>
    <button name="tutup">Tutup Ujian</button>
</form>
