<?php
require_once 'config.php';

$daftarPesan = $db->query('SELECT nama, pesan, created_at FROM pesan ORDER BY id DESC LIMIT 3')->fetch_all(MYSQLI_ASSOC);
$sukses = flash_get('sukses');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFIL BSG</title>

    <link rel="icon" type="image/png" href="image/logobulatBSG1.png">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/tambahan.css">
    <link rel="stylesheet" href="css/kenangan.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arizonia&family=Changa+One:ital@0;1&family=Merienda:wght@300..900&family=Rakkas&family=Smythe&family=Teko:wght@300..700&display=swap" rel="stylesheet">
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
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>

            <?= nav_tombol() ?>

            <button class="mobile-menu" aria-label="Buka menu">☰</button>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="hero-overlay"></div>
            <div class="container hero-content">
                <p class="hero-label">SELAMAT DATANG DI HALAMAN RESMI</p>
                <h1>
                    BEST SOLIDARITY
                    <br>
                    OF GENERATION 06
                </h1>
                <p class="hero-description">
                    Dari ruang kelas hingga kenangan di luar kelas,
                    kami melangkah bersama.
                    Inilah rumah digital Generation 06.
                    <br>
                    ELOK SARIANG, BURUAK SARISAU
                </p>

                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">Lihat Kami</a>
                    <a href="#services" class="btn btn-outline">Kenali lebih lanjut</a>
                </div>
            </div>
        </section>

        <section class="section about" id="services">
            <div class="container">
                <div class="section-heading">
                    <p class="section-label">GALERY</p>
                    <h2>Kenalan dengan Kami</h2>
                    <p>Wajah-wajah solid di balik Generation 06.</p>
                </div>

                <div class="card-grid">
                    <article class="service-card">
                        <div class="card-image">
                            <img src="image/bsgintro.jpeg" alt="About Us">
                        </div>
                        <div class="card-content">
                            <div class="card-icon">🪪</div>
                            <h3>About Us</h3>
                            <p>Berkenalan dengan semua member BSG.06</p>
                            <a href="about.php" class="card-link">Lihat Detail →</a>
                        </div>
                    </article>

                    <article class="service-card">
                        <div class="card-image">
                            <img src="image/kegiatanbsg.jpeg" alt="We Are">
                        </div>
                        <div class="card-content">
                            <div class="card-icon">📸</div>
                            <h3>We Are</h3>
                            <p>Semua cerita kami tuangkan di sini</p>
                            <a href="services.php" class="card-link">Lihat Detail →</a>
                        </div>
                    </article>

                    <article class="service-card">
                        <div class="card-image">
                            <img src="image/graduation.jpeg" alt="Graduation">
                        </div>
                        <div class="card-content">
                            <div class="card-icon">🎓</div>
                            <h3>Graduation</h3>
                            <p>Ini moment perpisahan kami</p>
                            <a href="services.php#galeri" class="card-link">Lihat Detail →</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="pesan-kesan">
            <div class="container">
                <div class="section-heading">
                    <p class="section-label">PESAN &amp; KESAN</p>
                    <h2>Kata Mereka tentang BSG.06</h2>
                    <p>Pesan terbaru dari teman-teman dan pengunjung.</p>
                </div>

                <?php if (!$daftarPesan): ?>
                    <p class="kosong">Belum ada pesan. Jadilah yang pertama!</p>
                <?php else: ?>
                    <div class="pesan-grid">
                        <?php foreach ($daftarPesan as $p): ?>
                            <article class="pesan-card">
                                <p class="pesan-isi">“<?= nl2br(e($p['pesan'])) ?>”</p>
                                <p class="pesan-meta"><strong><?= e($p['nama']) ?></strong> · <?= e(tanggal_id($p['created_at'])) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="contact section" id="contact">
            <div class="container contact-wrapper">
                <div class="contact-info">
                    <p class="section-label">INFORMASI KONTAK</p>
                    <h2>Hubungi Generation 06</h2>
                    <p class="contact-description">
                        Silakan hubungi kami melalui kanal
                        resmi di bawah ini untuk pertanyaan,
                        kerja sama, atau informasi kegiatan
                    </p>

                    <div class="contact-list">
                        <div class="contact-item">
                            <span class="contact-icon">📍</span>
                            <span>Indonesia, Sumatra Barat</span>
                        </div>

                        <div class="contact-item">
                            <span class="contact-icon">📞</span>
                            <span>+62 821 1*** ****</span>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <?php if ($sukses): ?><div class="alert alert-sukses" role="status"><?= e($sukses) ?></div><?php endif; ?>

                    <?php if (!user_login()): ?>
                        <h3 class="login-judul">Mau kirim pesan &amp; kesan?</h3>
                        <p class="login-info">Kamu perlu login dulu.</p>
                        <a href="login.php" class="btn btn-primary btn-submit">Login</a>
                        <p class="login-info" style="margin-top:12px">Belum punya akun? <a href="register.php" class="card-link">Daftar</a></p>
                    <?php else: ?>
                        <p class="login-info">Masuk sebagai <strong><?= e(user_login()['nama']) ?></strong></p>
                        <form method="POST" action="contact.php#contact">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label for="pesan">Pesan / Kesan</label>
                                <textarea id="pesan" name="pesan" rows="4" maxlength="1000" placeholder="Tulis pesan..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-submit">Kirim Pesan</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-top">
            <div class="footer-brand">
                <a href="index.php" class="footer-logo">
                    <img src="image/logobulatBSG1.png" alt="Logo Generation 06" class="footer-logo-img">
                    <strong>Generation 06</strong>
                </a>
                <p>
                    Setiap wajah punya cerita, setiap cerita punya makna.
                    <br>
                    ELOK SARIANG, BURUAK SARISAU
                </p>
            </div>

            <div class="footer-column">
                <h4>Quick Link</h4>
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="services.php">Services</a>
                <a href="contact.php">Contact</a>
            </div>

            <div class="footer-column">
                <h4>Jelajahi</h4>
                <a href="about.php">About Us</a>
                <a href="services.php">We Are</a>
                <a href="services.php#galeri">Graduation</a>
            </div>

            <div class="footer-column social-column">
                <h4>Ikuti Kami</h4>
                <div class="social-links">
                    <a href="https://www.instagram.com/b.s_generation06?stkn=cThxMXRucGNheGQw" aria-label="Instagram" target="_blank" rel="noopener noreferrer">ig</a>
                    <a href="https://www.tiktok.com/@b.s_generation06?_r=1&_t=ZS-9AGhPOoue1K" aria-label="TikTok" target="_blank" rel="noopener noreferrer">tt</a>
                </div>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>© 2026 Best Solidarity of Generation 06</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script src="js/app.js"></script>
</body>
</html>
