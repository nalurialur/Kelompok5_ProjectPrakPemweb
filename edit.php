<?php
require 'config/connection.php';

if (!isset($_SESSION['id_user']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$id_review = mysqli_real_escape_string($conn, $_GET['id']);

// ambil review (pastikan jurnalnya milik user yang login)
$query = mysqli_query($conn, "SELECT * FROM riview WHERE id_riview = '$id_review' AND id_journal IN
                              (SELECT id_journal FROM journals WHERE id_user = '$id_user')");
$r = mysqli_fetch_assoc($query);

if (!$r) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Review</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="desk-bg center-box">
    <div class="paper-card">
        <h3 class="serif">Edit Review Film</h3>
        <form action="logic/reviewAction.php" method="POST">
            <input type="hidden" name="update" value="1"> 
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($r['id_riview'], ENT_QUOTES); ?>">
            <input type="hidden" name="id_journal" value="<?php echo htmlspecialchars($r['id_journal'], ENT_QUOTES); ?>">

            <label>Judul Film:</label>
            <input type="text" name="movie_title" value="<?php echo htmlspecialchars($r['movie_title']); ?>" maxlength="100" required>
            <label>Poster (URL gambar):</label>
            <input type="text" name="poster_url" value="<?php echo htmlspecialchars($r['poster_path']); ?>" required>

            <label>Rating (1 - 5):</label>
            <input type="number" name="rating" min="1" max="5" value="<?php echo $r['rating']; ?>" required>

            <label>Isi Review:</label>
            <textarea name="review_text" rows="3" required><?php echo htmlspecialchars($r['riview_text']); ?></textarea>

            <button type="submit" name="update" class="btn">Update Review</button>
            <a href="journal_detail.php?id=<?php echo $r['id_journal']; ?>" class="del-link">Batal</a>
        </form>
    </div>
</body>
</html>
