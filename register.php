<?php
require 'config/connection.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - My Movie Journal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="desk-bg center-box">
    <div class="paper-card">
        <h3 class="serif">create account</h3>
        <p class="sub">start your own movie journal</p>

        <?php if (isset($_GET['error'])) { ?>
            <p class="error-msg"><?php htmlspecialchars($_GET['error']); ?></p>
        <?php } ?>

        <form action="logic/registerController.php" method="POST">
            <label>Username:</label>
            <input type="text" name="username" maxlength="50" required>

            <label>Password:</label>
            <input type="password" name="password" maxlength="50" required>

            <label>Konfirmasi Password:</label>
            <input type="password" name="password2" maxlength="50" required>

            <button type="submit" name="register" class="btn">create account</button>
        </form>

        <p class="switch-auth">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
