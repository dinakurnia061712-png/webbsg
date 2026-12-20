<?php
require_once 'config.php';

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $db->prepare('SELECT nama, jabatan, asal, motto FROM anggota
                          WHERE nama LIKE ? OR jabatan LIKE ? OR asal LIKE ?
                          ORDER BY id ASC');
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $anggota = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $anggota = $db->query('SELECT nama, jabatan, asal, motto FROM anggota ORDER BY id ASC')->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tentang Best Solidarity of Generation 06">
    <title>About - BSG.06</title>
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
                <li><a href="about.php" class="active">About</a></li>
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
            <p class="hero-label">TENTANG KAMI</p>
            <h1>BEST SOLIDARITY<br>OF GENERATION 06</h1>
            <p class="hero-description">
                Kami adalah Generation 06 yang dipersatukan oleh
                kebersamaan, persahabatan, dan berbagai cerita
                selama menjalani masa sekolah.
            </p>
            <a href="services.php" class="btn btn-primary">
                Lihat Kegiatan Kami
            </a>
        </div>
    </section>

    <section class="section about">
        <div class="container">
            <div class="section-heading">
                <p class="section-label">PROFIL KAMI</p>
                <h2>Lebih dari Sekadar Teman</h2>
                <p>
                    BSG.06 menjadi bagian dari perjalanan yang
                    penuh pengalaman, tawa, perjuangan, dan kenangan.
                </p>
            </div>

            <div class="card-grid">
                <article class="service-card">
                    <div class="card-image">
                        <img src="image/bsgintro.jpeg" alt="Anggota BSG">
                    </div>
                    <div class="card-content">
                        <div class="card-icon">🤝</div>
                        <h3>Kebersamaan</h3>
                        <p>
                            Menjaga hubungan dan saling mendukung
                            dalam berbagai keadaan.
                        </p>
                    </div>
                </article>

                <article class="service-card">
                    <div class="card-image">
                        <img src="image/kegiatanbsg.jpeg" alt="Kegiatan BSG">
                    </div>
                    <div class="card-content">
                        <div class="card-icon">📸</div>
                        <h3>Kenangan</h3>
                        <p>
                            Mengabadikan momen sederhana yang
                            menjadi cerita berharga bagi kami.
                        </p>
                    </div>
                </article>

                <article class="service-card">
                    <div class="card-image">
                        <img src="image/graduation.jpeg" alt="Kelulusan BSG">
                    </div>
                    <div class="card-content">
                        <div class="card-icon">🎓</div>
                        <h3>Perjalanan</h3>
                        <p>
                            Setiap langkah menjadi pengalaman
                            yang akan selalu kami kenang.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="anggota">
        <div class="container">
            <div class="section-heading">
                <p class="section-label">ANGGOTA</p>
                <h2>Wajah-wajah Generation 06</h2>
                <p>Ada <?= count($anggota) ?> anggota<?= $q !== '' ? ' untuk pencarian “' . e($q) . '”' : '' ?>.</p>
            </div>

            <form method="GET" action="about.php#anggota" class="toolbar toolbar-center">
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama, jabatan, atau asal..." aria-label="Cari anggota">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                <?php if ($q !== ''): ?><a href="about.php#anggota" class="btn btn-light btn-sm">Reset</a><?php endif; ?>
            </form>

            <?php if (!$anggota): ?>
                <p class="kosong">Data anggota tidak ditemukan.</p>
            <?php else: ?>
                <div class="member-grid">
                    <?php foreach ($anggota as $a): ?>
                        <article class="member-card">
                            <div class="avatar"><?= e(mb_strtoupper(mb_substr($a['nama'], 0, 1))) ?></div>
                            <h3><?= e($a['nama']) ?></h3>
                            <span class="badge"><?= e($a['jabatan']) ?></span>
                            <?php if ($a['asal']): ?><p class="member-asal">📍 <?= e($a['asal']) ?></p><?php endif; ?>
                            <?php if ($a['motto']): ?><p class="member-motto">“<?= e($a['motto']) ?>”</p><?php endif; ?>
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
