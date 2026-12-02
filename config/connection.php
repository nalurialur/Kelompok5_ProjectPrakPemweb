<?php
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "movie_journal");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// mulai session (biar bisa simpan data login)
session_start();
?>
