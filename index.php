<?php
require_once "koneksi.php";

$result = mysqli_query($koneksi, "SELECT id, nama, email, pesan, tanggal_kirim FROM buku_tamu ORDER BY tanggal_kirim DESC");
$total = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Cerita | Buku Tamu Kampus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">RC</span><span>ruang<span class="brand-light">cerita.</span></span></a>
    <span class="top-note">BUKU TAMU KAMPUS</span>
</header>

<main class="container">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">SELAMAT DATANG DI KAMPUS KAMI</p>
            <h1>Setiap kunjungan,<br><em>punya cerita.</em></h1>
            <p class="hero-desc">Tinggalkan pesan, kesan, atau saran kamu melalui buku tamu digital kami.</p>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="sun"></div><div class="art-card"><span>HELLO!</span><strong>✳</strong><small>YOUR STORY<br>MATTERS</small></div>
            <div class="art-dot dot-one"></div><div class="art-dot dot-two"></div>
        </div>
    </section>

    <section class="content-grid">
        <div class="form-panel">
            <div class="section-heading">
                <div><p class="eyebrow">BAGIKAN CERITAMU</p><h2>Isi buku tamu</h2></div>
                <span class="step">01 / 02</span>
            </div>
            <form action="proses.php" method="POST">
                <label for="nama">Nama lengkap</label>
                <input type="text" id="nama" name="nama" maxlength="80" placeholder="Masukkan nama kamu" required>

                <label for="email">Alamat email</label>
                <input type="email" id="email" name="email" maxlength="120" placeholder="nama@email.com" required>

                <label for="pesan">Pesan dan kesan</label>
                <textarea id="pesan" name="pesan" rows="5" maxlength="500" placeholder="Tuliskan pesan kamu di sini..." required></textarea>
                <div class="form-foot"><small>Maksimal 500 karakter</small><button type="submit">Kirim pesan <span>↗</span></button></div>
            </form>
        </div>

        <aside class="side-panel">
            <div class="quote-mark">“</div>
            <p class="quote">Hal kecil yang kamu tulis hari ini bisa menjadi kenangan berharga esok hari.</p>
            <div class="quote-line"></div>
            <p class="quote-caption">TERIMA KASIH SUDAH BERKUNJUNG</p>
            <div class="stats"><strong><?= $total ?></strong><span>pesan tersimpan<br>di buku tamu</span></div>
        </aside>
    </section>

    <section class="messages">
        <div class="section-heading">
            <div><p class="eyebrow">CERITA PENGUNJUNG</p><h2>Pesan terbaru</h2></div>
            <span class="step">TERSIMPAN DI DATABASE</span>
        </div>
        <?php if ($total > 0): ?>
            <div class="message-list">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <article class="message-card">
                    <div class="avatar"><?= strtoupper(substr($row["nama"], 0, 1)) ?></div>
                    <div class="message-body">
                        <div class="message-meta"><strong><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></strong><span><?= htmlspecialchars(date("d M Y, H:i", strtotime($row["tanggal_kirim"])), ENT_QUOTES, "UTF-8") ?></span></div>
                        <p><?= nl2br(htmlspecialchars($row["pesan"], ENT_QUOTES, "UTF-8")) ?></p>
                        <small><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></small>
                    </div>
                </article>
            <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">Belum ada pesan. Jadilah pengunjung pertama yang meninggalkan cerita!</div>
        <?php endif; ?>
    </section>
</main>
<footer><span>© <?= date("Y") ?> Ruang Cerita</span><span>Dibuat sebagai aplikasi buku tamu kampus</span></footer>
</body>
</html>
