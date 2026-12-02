<?php
require 'config/connection.php';

// kalau sudah login, langsung ke halaman utama
if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

// ambil username yang diingat (kalau ada)
$username_ingat = "";
if (isset($_COOKIE['remember_usn'])) {
    $username_ingat = $_COOKIE['remember_usn'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - My Movie Journal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="desk-bg center-box">
    <div class="paper-card">
        <h3 class="serif">my movie journal</h3>
        <p class="sub">login to your journal account</p>

        <?php if (isset($_GET['error'])) { ?>
            <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php } ?>

        <?php if (isset($_GET['pesan'])) { ?>
            <p class="success-msg"><?php echo htmlspecialchars($_GET['pesan']); ?></p>
        <?php } ?>

        <form action="logic/loginController.php" method="POST">
            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username_ingat); ?>" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label class="checkbox-row">
                <input type="checkbox" name="remember"> remember me
            </label>

            <button type="submit" name="login" class="btn">login</button>
        </form>

        <p class="switch-auth">Belum punya akun? <a href="register.php">Buat akun</a></p>
    </div>
</body>
</html>
