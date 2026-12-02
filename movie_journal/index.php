<?php
require 'config/connection.php';

// kalau belum login, kembali ke halaman login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

// ambil semua jurnal milik user
$result = mysqli_query($conn, "SELECT * FROM journals WHERE id_user = '$id_user'");
$jumlah_jurnal = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Digital Movie Journal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="desk-bg">
    <header class="marquee-bar">
        <div class="stripes"></div>
        <div class="nav-inner">
            <h1 class="serif">my movie journal</h1>
            <div>
                <span style="margin-right: 15px; font-size: 14px;">Halo, <?php echo htmlspecialchars($username); ?>!</span>
                <a href="logic/logout.php" class="btn-gold" onclick="return confirm('Yakin mau logout?')">Logout</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="flex-between" style="margin-bottom: 30px;">
            <h2 class="serif">My Journal Collection</h2>
            <button type="button" class="btn-sm" onclick="bukaModal('modalJurnal')">+ make new journal</button>
        </div>

        <section class="moodboard">
            <?php
            if ($jumlah_jurnal == 0) {
                echo "<p style='color:#6B1D2F;'>there's no journal yet. Click <b>+ make new journal</b> to start!</p>";
            } else {
                $urutan = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $id_journal = $row['id_journal'];
                    $judul = htmlspecialchars($row['title']);
                    $cover = $row['cover_style'];

                    // buku dibuat miring kiri / kanan bergantian
                    if ($urutan % 2 == 0) {
                        $kelas_miring = "miring-kanan";
                    } else {
                        $kelas_miring = "miring-kiri";
                    }

                    // hitung jumlah film di jurnal ini
                    $q_hitung = mysqli_query($conn, "SELECT * FROM riview WHERE id_journal = '$id_journal'");
                    $total_film = mysqli_num_rows($q_hitung);
            ?>
                    <div class="slot <?php echo $kelas_miring; ?>">
                        <a href="journal_detail.php?id=<?php echo $id_journal; ?>" class="book cover-<?php echo $cover; ?>">
                            <span class="mono-badge"><?php echo $total_film; ?> FILMS</span>
                            <h3 class="serif"><?php echo $judul; ?></h3>
                        </a>
                        <a href="logic/journalAction.php?del=<?php echo $id_journal; ?>"
                           onclick="return confirm('Hapus jurnal ini beserta semua isinya?')"
                           class="del-link">× Hapus</a>
                    </div>
            <?php
                    $urutan++;
                }
            }
            ?>
        </section>
    </main>

    <!-- popup tambah jurnal -->
    <div id="modalJurnal" class="modal">
        <div class="paper-card">
            <span class="close" onclick="if (confirm('Yakin batal? Isi form akan hilang.')) tutupModal('modalJurnal')">&times;</span>
            <h3 class="serif">new film journal</h3>
            <form action="logic/journalAction.php" method="POST">
                <input type="hidden" name="create" value="1">
                <label>journal title:</label>
                <input type="text" name="title" placeholder="ex: 2000s Romcom" maxlength="100" required>

                <label>choose journal cover:</label>
                <select name="cover_style">
                    <option value="velvet">maroon</option>
                    <option value="striped">cinema striped</option>
                    <option value="kraft">kraft paper</option>
                    <option value="leather">espresso</option>
                </select>

                <button type="submit" name="create" class="btn">save journal</button>
            </form>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>
