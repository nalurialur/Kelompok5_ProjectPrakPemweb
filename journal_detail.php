<?php
require 'config/connection.php';

if (!isset($_SESSION['id_user']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$id_journal = mysqli_real_escape_string($conn, $_GET['id']);

// ambil data jurnal (harus milik user yang login)
$q_journal = mysqli_query($conn, "SELECT * FROM journals WHERE id_journal = '$id_journal' AND id_user = '$id_user'");
$journal = mysqli_fetch_assoc($q_journal);

if (!$journal) {
    header("Location: index.php");
    exit();
}

// ambil semua review film di jurnal ini
$q_review = mysqli_query($conn, "SELECT * FROM riview WHERE id_journal = '$id_journal'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($journal['title']); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="desk-bg">
    <div class="top-bar">
        <a href="index.php" class="btn-sm">&larr; back</a>
        <span class="mono-badge"><?php echo htmlspecialchars($journal['title']); ?></span>
    </div>

    <div class="open-book">
        <!-- halaman kiri : poster film -->
        <div class="page">
            <div class="flex-between">
                <span class="mono-badge">reel collection</span>
                <button type="button" onclick="bukaModal('modalReview')" class="btn-sm">+ Add Film</button>
            </div>

            <div class="polaroids">
                <?php
                $no = 1;
                while ($r = mysqli_fetch_assoc($q_review)) {
                    if ($no % 2 == 0) {
                        $miring = "miring-kanan";
                    } else {
                        $miring = "miring-kiri";
                    }
                ?>
                    <div class="polaroid <?php echo $miring; ?>"
                         data-id="<?php echo htmlspecialchars($r['id_riview'], ENT_QUOTES); ?>"
                         data-jid="<?php echo htmlspecialchars($id_journal, ENT_QUOTES); ?>"
                         data-judul="<?php echo htmlspecialchars($r['movie_title'], ENT_QUOTES); ?>"
                         data-poster="<?php echo htmlspecialchars($r['poster_path'], ENT_QUOTES); ?>"
                         data-rating="<?php echo $r['rating']; ?>"
                         data-ulasan="<?php echo htmlspecialchars($r['riview_text'], ENT_QUOTES); ?>"
                         onclick="tampilReview(this)">
                        <img src="<?php echo htmlspecialchars($r['poster_path']); ?>" alt="Poster">
                        <span><?php echo htmlspecialchars($r['movie_title']); ?></span>
                    </div>
                <?php
                    $no++;
                }
                ?>
            </div>
        </div>

        <!-- tengah buku -->
        <div class="spine"></div>

        <!-- halaman kanan : isi review -->
        <div class="page lined" id="reviewBox">
            <p class="handwriting">click one of those posters to see the review</p>
        </div>
    </div>

    <!-- popup tambah review -->
    <div id="modalReview" class="modal">
        <div class="paper-card">
            <span class="close" onclick="if (confirm('Yakin batal? Isi form akan hilang.')) tutupModal('modalReview')">&times;</span>
            <h3 class="serif">add review</h3>
            <form action="logic/reviewAction.php" method="POST">
                <input type="hidden" name="create" value="1">
                <input type="hidden" name="id_journal" value="<?php echo htmlspecialchars($id_journal, ENT_QUOTES); ?>">

                <label>Movie title:</label>
                <input type="text" name="movie_title" placeholder="movie title" maxlength="100" required>

                <label>Movie poster (URL gambar):</label>
                <input type="text" name="poster_url" placeholder="https://contoh.com/poster.jpg" required>

                <label>Rating (1 - 5):</label>
                <input type="number" name="rating" min="1" max="5" value="5" required>

                <label>Review:</label>
                <textarea name="review_text" rows="3" placeholder="add review..." required></textarea>

                <button type="submit" name="create" class="btn">save review</button>
            </form>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>
