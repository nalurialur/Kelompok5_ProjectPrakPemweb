<?php
require '../config/connection.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// 1. TAMBAH REVIEW
if (isset($_POST['create'])) {
    $id_riview   = uniqid("R");
    $id_journal  = mysqli_real_escape_string($conn, $_POST['id_journal']);
    $movie_title = mysqli_real_escape_string($conn, $_POST['movie_title']);
    $poster_path = mysqli_real_escape_string($conn, $_POST['poster_url']);
    $rating      = (int) $_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    // pastikan jurnalnya milik user yang login
    $cek = mysqli_query($conn, "SELECT * FROM journals WHERE id_journal = '$id_journal' AND id_user = '$id_user'");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "INSERT INTO riview (id_riview, id_journal, movie_title, poster_path, riview_text, rating)
                             VALUES ('$id_riview', '$id_journal', '$movie_title', '$poster_path', '$review_text', '$rating')");
    }

    header("Location: ../journal_detail.php?id=" . $id_journal);
    exit();
}

// 2. UPDATE REVIEW
if (isset($_POST['update'])) {
    $id          = mysqli_real_escape_string($conn, $_POST['id']);
    $id_journal  = mysqli_real_escape_string($conn, $_POST['id_journal']);
    $movie_title = mysqli_real_escape_string($conn, $_POST['movie_title']);
    $poster_path = mysqli_real_escape_string($conn, $_POST['poster_url']);
    $rating      = (int) $_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    mysqli_query($conn, "UPDATE riview SET movie_title = '$movie_title', poster_path = '$poster_path',
                         rating = '$rating', riview_text = '$review_text'
                         WHERE id_riview = '$id' AND id_journal IN
                         (SELECT id_journal FROM journals WHERE id_user = '$id_user')");

    header("Location: ../journal_detail.php?id=" . $id_journal);
    exit();
}

// 3. HAPUS REVIEW
if (isset($_GET['del'])) {
    $id         = mysqli_real_escape_string($conn, $_GET['del']);
    $id_journal = mysqli_real_escape_string($conn, $_GET['jid']);

    mysqli_query($conn, "DELETE FROM riview WHERE id_riview = '$id' AND id_journal IN
                         (SELECT id_journal FROM journals WHERE id_user = '$id_user')");

    header("Location: ../journal_detail.php?id=" . $id_journal);
    exit();
}

// Jika file diakses langsung tanpa aksi apa pun, baru arahkan ke index
header("Location: ../index.php");
exit();
?>