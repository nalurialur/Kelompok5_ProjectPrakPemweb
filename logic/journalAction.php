<?php
require '../config/connection.php';

$id_user = $_SESSION['id_user'];

// TAMBAH JURNAL
if (isset($_POST['create'])) {
    $id_journal  = uniqid("J");
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $cover_style = mysqli_real_escape_string($conn, $_POST['cover_style']);

    mysqli_query($conn, "INSERT INTO journals (id_journal, id_user, title, cover_style)
                         VALUES ('$id_journal', '$id_user', '$title', '$cover_style')");

    header("Location: ../index.php");
    exit();
}

// HAPUS JURNAL
if (isset($_GET['del'])) {
    $id_journal = mysqli_real_escape_string($conn, $_GET['del']);

    // hapus dulu review di dalam jurnal, baru jurnalnya
    mysqli_query($conn, "DELETE FROM riview WHERE id_journal IN
                         (SELECT id_journal FROM journals WHERE id_journal = '$id_journal' AND id_user = '$id_user')");
    mysqli_query($conn, "DELETE FROM journals WHERE id_journal = '$id_journal' AND id_user = '$id_user'");

    header("Location: ../index.php");
    exit();
}
?>
