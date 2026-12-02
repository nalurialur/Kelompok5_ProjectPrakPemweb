<?php
require '../config/connection.php';

session_destroy();
header("Location: ../login.php?pesan=Kamu sudah logout");
exit();
?>
