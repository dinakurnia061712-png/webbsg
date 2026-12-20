<?php
require_once 'config.php';

$errors = [];
$pesanBaru = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    wajib_login();
    csrf_cek();
    $pesanBaru = trim($_POST['pesan'] ?? '');

    if ($pesanBaru === '') $errors['pesan'] = 'Pesan wajib diisi.';
    elseif (mb_strlen($pesanBaru) < 10) $errors['pesan'] = 'Pesan minimal 10 karakter.';
    elseif (mb_strlen($pesanBaru) > 1000) $errors['pesan'] = 'Pesan maksimal 1000 karakter.';

    if (!$errors) {
        $u = user_login();
        $q = $db->prepare('SELECT email FROM users WHERE id = ?');
        $q->bind_param('i', $u['id']);
        $q->execute();
        $email = $q->get_result()->fetch_row()[0] ?? '';

        $s = $db->prepare('INSERT INTO pesan (user_id, nama, email, pesan) VALUES (?, ?, ?, ?)');
        $s->bind_param('isss', $u['id'], $u['nama'], $email, $pesanBaru);
        $s->execute();
        flash_set('sukses', 'Terima kasih! Pesan kamu berhasil dikirim.');
        header('Location: contact.php#contact');
        exit;
    }
}

$daftar = $db->query('SELECT nama, pesan, created_at FROM pesan ORDER BY id DESC LIMIT 6')->fetch_all(MYSQLI_ASSOC);
$sukses = flash_get('sukses');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hubungi Best Solidarity of Generation 06">
    <title>Contact - BSG.06</title>
    <link rel="icon" type="image/png" href="image/logobulatBSG1.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/tambahan.css">
</head>
<body>

<header class="navbar">
    <div class="container navbar-content">
        <a class="nav-brand" href="index.php">
            <img src="image/logobulatBSG1.png" alt="Logo BSG">
            <span class="brand-title">BEST SOLIDARITY<br>OF GENERATION 06</span>
        </a>

        <nav class="navbar-menu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </nav>

        <?= nav_tombol() ?>
        <button class="mobile-menu" aria-label="Buka menu">☰</button>
    </div>
</header>

<main>
    <section class="section contact" id="contact">
        <div class="container contact-wrapper">

            <div class="contact-info">
                <p class="section-label">INFORMASI KONTAK</p>
                <h1>Hubungi Generation 06</h1>
                <p class="contact-description">
                    Punya pesan, kesan, atau ingin berbagi cerita
                    bersama kami? Silakan isi formulir di samping.
                </p>

                <div class="contact-list">
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <span>Sumatra Barat, Indonesia</span>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">📞</span>
                        <span>+62 821 1*** ****</span>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">📸</span>
                        <a href="https://www.instagram.com/b.s_generation06/"
                           target="_blank" rel="noopener noreferrer">
                            Instagram BSG.06
                        </a>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon">🎵</span>
                        <a href="https://www.tiktok.com/@b.s_generation06"
                           target="_blank" rel="noopener noreferrer">
                            TikTok BSG.06
                        </a>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <?php if ($sukses): ?><div class="alert alert-sukses" role="status"><?= e($sukses) ?></div><?php endif; ?>
                <?php if ($errors): ?><div class="alert alert-error" role="alert">Periksa kembali isian formulir kamu.</div><?php endif; ?>

                <?php if (!user_login()): ?>
                    <h3 class="login-judul">Mau kirim pesan &amp; kesan?</h3>
                    <p class="login-info">Kamu perlu login dulu.</p>
                    <a href="login.php" class="btn btn-primary btn-submit">Login</a>
                    <p class="login-info" style="margin-top:12px">Belum punya akun? <a href="register.php" class="card-link">Daftar</a></p>
                <?php else: ?>
                    <p class="login-info">Masuk sebagai <strong><?= e(user_login()['nama']) ?></strong></p>
                    <form id="contact-form" method="POST" action="contact.php#contact">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="pesan">Pesan / Kesan</label>
                            <textarea id="pesan" name="pesan" rows="4" maxlength="1000"
                                      data-counter="hitung-pesan"
                                      placeholder="Tulis pesan atau kesan kamu..."
                                      class="<?= isset($errors['pesan']) ? 'is-invalid' : '' ?>"
                                      required><?= e($pesanBaru) ?></textarea>
                            <small class="char-count" id="hitung-pesan">0 / 1000</small>
                            <?php if (isset($errors['pesan'])): ?><small class="field-error"><?= e($errors['pesan']) ?></small><?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary btn-submit">Kirim Pesan</button>
                    </form>
                    <p class="login-info" style="margin-top:12px"><a href="pesan_saya.php" class="card-link">Kelola pesan saya →</a></p>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <p class="section-label">PESAN &amp; KESAN</p>
                <h2>Kata Mereka tentang BSG.06</h2>
                <p>Pesan terbaru dari teman-teman dan pengunjung.</p>
            </div>

            <?php if (!$daftar): ?>
                <p class="kosong">Belum ada pesan. Jadilah yang pertama!</p>
            <?php else: ?>
                <div class="pesan-grid">
                    <?php foreach ($daftar as $p): ?>
                        <article class="pesan-card">
                            <p class="pesan-isi">“<?= nl2br(e($p['pesan'])) ?>”</p>
                            <p class="pesan-meta"><strong><?= e($p['nama']) ?></strong> · <?= e(tanggal_id($p['created_at'])) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer-bottom">
        <p>© 2026 Best Solidarity of Generation 06</p>
        <p>ELOK SARIANG, BURUAK SARISAU</p>
    </div>
</footer>

<script src="js/script.js"></script>
<script src="js/app.js"></script>
</body>
</html>
