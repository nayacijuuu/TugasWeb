<?php 
include 'config.php';

if (isset($_POST['kirim'])) {
    $judul = $_POST['judul'];
    $tanggal = $_POST['tanggal'];
    $skor = $_POST['skor'];
    $platform = $_POST['platform'];
    $review = $_POST['review'];

    if ($judul != "" && $review != "") {
        mysqli_query($conn, "INSERT INTO review (judul,tanggal,skor,platform,isi)
        VALUES ('$judul','$tanggal','$skor','$platform','$review')");

        header("Location: index.php?status=sukses");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>LetterView</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <h1 class="title">LetterView</h1>
    <p class="tagline"><em>Temukan review series dan film terbaik di sini.</em></p>
</header>

<nav class="navbar">
    <a href="index.php">Beranda</a>
    <a href="page2.html">Explore Series</a>
    <a href="#">Top Rated</a>
    <a href="#">Profil Pengguna</a>
</nav>

<main class="container">

    <h2>Review Terpopuler</h2>

    <article class="review-card">
        <h3 class="series-title">Stranger Things (Netflix Series)</h3>
        <p>
            Series ini membawa kita kembali ke era 80-an yang penuh dengan 
            <strong>misteri supernatural</strong> dan <b>persahabatan</b>.
        </p>
        <img src="stranger_things_poster.jfif">
        <p class="rating">⭐ 4.9/5</p>
    </article>

    <hr>

    <h2>Bagikan Review Kamu</h2>

    <!-- FORM SUDAH FIX -->
    <form class="review-form" method="POST">

        <input type="text" name="judul" id="judul" placeholder="Contoh: Stranger Things" required>

        <input type="date" name="tanggal" required>

        <input type="number" name="skor" id="skor" min="1" max="5" required>

        <select name="platform">
            <option>Netflix</option>
            <option>Disney+</option>
            <option>HBO Go</option>
            <option>Prime Video</option>
        </select>

        <textarea name="review" id="review" placeholder="Apa bagian favoritmu?" required></textarea>

        <button type="submit" name="kirim">Posting Review</button>

        <p id="pesan"></p>
    </form>

    <!-- NOTIF -->
    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
        echo "<p style='color:green;'>Review berhasil dikirim!</p>";
    }
    ?>

    <hr>

    <h2>Review Terbaru</h2>

    <?php
    $data = mysqli_query($conn, "SELECT * FROM review ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($data)) {
    ?>
        <article class="review-card">
            <h3><?php echo $row['judul']; ?></h3>
            <p><?php echo $row['isi']; ?></p>
            <p>Platform: <?php echo $row['platform']; ?></p>
            <p class="rating">⭐ <?php echo $row['skor']; ?>/5</p>
        </article>
    <?php } ?>

</main>

<footer class="footer">
    <p>&copy; 2026 LetterView</p>
</footer>

<script src="script.js"></script>
</body>
</html>