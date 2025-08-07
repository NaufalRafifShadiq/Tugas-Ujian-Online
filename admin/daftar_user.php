<?php
session_start();
include '../config/db.php';
if ($_SESSION['user']['role'] != 'admin') die("Akses ditolak");

$users = mysqli_query($conn, "SELECT * FROM users");
echo "<h2>Daftar Pengguna</h2>";
while ($u = mysqli_fetch_assoc($users)) {
    echo "<p>{$u['nama']} - {$u['username']} - Role: {$u['role']}</p>";
}
