<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nama  = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$pesan = trim($_POST["pesan"] ?? "");

$errors = [];

if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
} elseif (mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama maksimal 80 karakter.";
}

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Masukkan alamat email yang valid.";
} elseif (mb_strlen($email, "UTF-8") > 120) {
    $errors[] = "Email maksimal 120 karakter.";
}

if ($pesan === "") {
    $errors[] = "Pesan wajib diisi.";
} elseif (mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan maksimal 500 karakter.";
}

if (!empty($errors)) {
    http_response_code(422);
    ?>
    <!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Periksa Data</title><link rel="stylesheet" href="style.css"></head>
    <body><main class="result-wrap"><div class="result-card error"><p class="eyebrow">DATA BELUM VALID</p><h1>Periksa kembali, ya.</h1><ul>
    <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li><?php endforeach; ?>
    </ul><a class="back-link" href="index.php">← Kembali ke formulir</a></div></main></body></html>
    <?php
    exit;
}

$sql = "INSERT INTO buku_tamu (nama, email, pesan) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Gagal menyiapkan query: " . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, "UTF-8"));
}

mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $pesan);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pesan Terkirim | Ruang Cerita</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="success-page">
        <header class="topbar">
            <a class="brand" href="index.php"><span class="brand-mark">RC</span><span>ruang<span class="brand-light">cerita.</span></span></a>
            <span class="top-note">BUKU TAMU KAMPUS</span>
        </header>

        <main class="success-wrap">
            <section class="success-card">
                <div class="success-main">
                    <p class="eyebrow">BUKU TAMU KAMPUS</p>
                    <div class="success-heading">
                        <span class="success-icon">✓</span>
                        <div>
                            <h1>Data berhasil diterima.</h1>
                            <p class="success-subtitle">Terima kasih sudah meluangkan waktu untuk berbagi cerita.</p>
                        </div>
                    </div>

                    <div class="submitted-data">
                        <div class="data-row">
                            <span class="data-label">Nama</span>
                            <span class="data-value"><?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?></span>
                        </div>
                        <div class="data-row">
                            <span class="data-label">Email</span>
                            <span class="data-value"><?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?></span>
                        </div>
                        <div class="data-row data-message">
                            <span class="data-label">Pesan</span>
                            <span class="data-value"><?= nl2br(htmlspecialchars($pesan, ENT_QUOTES, "UTF-8")) ?></span>
                        </div>
                    </div>

                    <div class="success-note">
                        <span class="note-mark">✳</span>
                        <p>Pesan kamu berhasil disimpan ke database buku tamu kampus.</p>
                    </div>
                    <a class="success-back" href="index.php"><span>←</span> Kembali ke form</a>
                </div>

                <aside class="success-aside" aria-hidden="true">
                    <div class="aside-sun"></div>
                    <div class="aside-card">
                        <span class="aside-card-top">YOUR STORY</span>
                        <strong>✳</strong>
                        <span class="aside-card-bottom">MATTERS<br>TO US</span>
                    </div>
                    <span class="aside-dot aside-dot-one"></span>
                    <span class="aside-dot aside-dot-two"></span>
                    <p>Setiap kunjungan,<br><em>punya cerita.</em></p>
                </aside>
            </section>
        </main>

        <footer class="success-footer">
            <span>© <?= date("Y") ?> Ruang Cerita</span>
            <span>Dibuat sebagai aplikasi buku tamu kampus</span>
        </footer>
    </body>
    </html>
    <?php
    exit;
}

$errorDb = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
http_response_code(500);
echo "Data gagal disimpan: " . htmlspecialchars($errorDb, ENT_QUOTES, "UTF-8");
