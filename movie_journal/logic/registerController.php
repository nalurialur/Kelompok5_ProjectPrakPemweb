<?php
require '../config/connection.php';

if (isset($_POST['register'])) {
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']);
    $password2 = mysqli_real_escape_string($conn, $_POST['password2']);

    // cek password sama atau tidak
    if ($password != $password2) {
        header("Location: ../register.php?error=Konfirmasi password tidak sama");
        exit();
    }

    // cek username sudah dipakai atau belum
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../register.php?error=Username sudah dipakai");
        exit();
    }

    // simpan akun baru
    $id_user = uniqid("U");
    mysqli_query($conn, "INSERT INTO user (id_user, username, password) VALUES ('$id_user', '$username', '$password')");

    header("Location: ../login.php?pesan=Akun berhasil dibuat, silakan login");
    exit();
}
?>
