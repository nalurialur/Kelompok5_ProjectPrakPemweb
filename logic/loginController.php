<?php
require '../config/connection.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username' AND password = '$password'");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        // simpan data login di session
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];

        // remember me: simpan username di cookie selama 7 hari
        if (isset($_POST['remember'])) {
            setcookie('remember_usn', $data['username'], time() + (86400 * 7), '/');
        } else {
            setcookie('remember_usn', '', time() - 3600, '/');
        }

        header("Location: ../index.php");
    } else {
        header("Location: ../login.php?error=Username atau password salah");
    }
    exit();
}
?>
