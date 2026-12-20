<?php
require_once 'config.php';

$kategoriOk = daftar_kategori();
$errK = [];
$oldK = ['judul' => '', 'kategori' => 'Kegiatan', 'cerita' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    wajib_login();
    csrf_cek();
    foreach (['judul', 'kategori', 'cerita'] as $f) {
        $oldK[$f] = trim($_POST[$f] ?? '');
    }

    if ($oldK['judul'] === '') $errK['judul'] = 'Judul wajib diisi.';
    elseif (mb_strlen($oldK['judul']) < 5 || mb_strlen($oldK['judul']) > 120) $errK['judul'] = 'Judul harus 5–120 karakter.';

    if (!in_array($oldK['kategori'], $kategoriOk, true)) $errK['kategori'] = 'Pilih kategori yang tersedia.';

    if ($oldK['cerita'] === '') $errK['cerita'] = 'Cerita wajib diisi.';
    elseif (mb_strlen($oldK['cerita']) < 20) $errK['cerita'] = 'Cerita minimal 20 karakter.';
    elseif (mb_strlen($oldK['cerita']) > 2000) $errK['cerita'] = 'Cerita maksimal 2000 karakter.';

    if (!$errK) {
        $u = user_login();
        $stmt = $db->prepare('INSERT INTO kenangan (user_id, nama, judul, kategori, cerita) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('issss', $u['id'], $u['nama'], $oldK['judul'], $oldK['kategori'], $oldK['cerita']);
        $stmt->execute();
        flash_set('sukses', 'Terima kasih! Kenanganmu sudah dibagikan.');
        header('Location: services.php#form-kenangan');
        exit;
    }
}

$filter = $_GET['kategori'] ?? '';
if (in_array($filter, $kategoriOk, true)) {
    $stmt = $db->prepare('SELECT nama, judul, kategori, cerita, created_at FROM kenangan WHERE kategori = ? ORDER BY id DESC LIMIT 12');
    $stmt->bind_param('s', $filter);
    $stmt->execute();
    $daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $filter = '';
    $daftar = $db->query('SELECT nama, judul, kategori, cerita, created_at FROM kenangan ORDER BY id DESC LIMIT 12')->fetch_all(MYSQLI_ASSOC);
}
$sukses = flash_get('sukses');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Galeri dan kegiatan Best Solidarity of Generation 06">
    <title>Services - BSG.06</title>
    <link rel="icon" type="image/png" href="image/logobulatBSG1.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/tambahan.css">
    <link rel="stylesheet" href="css/kenangan.css">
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
                <li><a href="services.php" class="active">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>

        <?= nav_tombol() ?>
        <button class="mobile-menu" aria-label="Buka menu">☰</button>
    </div>
</header>

<main>
    <section class="section about">
        <div class="container">
            <div class="section-heading">
                <p class="section-label">GALERI BSG.06</p>
                <h1>Cerita dalam Setiap Momen</h1>
                <p>
                    Dari kegiatan bersama sampai momen kelulusan,
                    semua menjadi bagian dari cerita Generation 06.
                </p>
            </div>

            <div class="card-grid card-grid-kenangan">
                <article class="service-card">
                    <div class="card-image">
                        <img src="image/bsgintro.jpeg" alt="Perkenalan anggota BSG">
                    </div>
                    <div class="card-content">
                        <div class="card-icon">🪪</div>
                        <h2>About Us</h2>
                        <p>
                            Kenali anggota dan orang-orang yang
                            menjadi bagian dari BSG.06.
                        </p>
                        <a href="about.php" class="card-link">
                            Kenali Kami →
                        </a>
                    </div>
                </article>

                <article class="service-card card-lebar">
                    <div class="card-lebar-atas">
                        <div class="card-lebar-info">
                            <div class="card-image">
                                <img src="image/kegiatanbsg.jpeg" alt="Kegiatan bersama BSG">
                            </div>
                            <div class="card-content">
                                <div class="card-icon">📸</div>
                                <h2>We Are</h2>
                                <p>
                                    Kumpulan cerita, kegiatan, dan
                                    keseruan kami selama bersama.
                                    Punya kenangan bersama BSG.06? Ceritakan di sini.
                                </p>
                                <a href="#daftar-kenangan" class="card-link">
                                    Lihat Galeri →
                                </a>
                            </div>
                        </div>

                        <div class="card-lebar-form" id="form-kenangan">
                            <?php if ($sukses): ?><div class="alert alert-sukses" role="status"><?= e($sukses) ?></div><?php endif; ?>
                            <?php if ($errK): ?><div class="alert alert-error" role="alert">Periksa kembali isian formulir kamu.</div><?php endif; ?>

                            <?php if (!user_login()): ?>
                                <h3 class="login-judul">Punya kenangan bersama BSG.06?</h3>
                                <p class="login-info">Login dulu untuk membagikan ceritamu.</p>
                                <a href="login.php" class="btn btn-primary btn-submit">Login</a>
                                <p class="login-info" style="margin-top:12px">Belum punya akun? <a href="register.php" class="card-link">Daftar</a></p>
                            <?php else: ?>
                                <p class="login-info">Masuk sebagai <strong><?= e(user_login()['nama']) ?></strong></p>
                                <form method="POST" action="services.php#form-kenangan">
                                    <?= csrf_field() ?>

                                    <div class="form-group">
                                        <label for="k-kategori">Kategori</label>
                                        <select id="k-kategori" name="kategori" class="<?= isset($errK['kategori']) ? 'is-invalid' : '' ?>" required>
                                            <?php foreach ($kategoriOk as $k): ?>
                                                <option value="<?= e($k) ?>" <?= $oldK['kategori'] === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if (isset($errK['kategori'])): ?><small class="field-error"><?= e($errK['kategori']) ?></small><?php endif; ?>
                                    </div>

                                    <div class="form-group">
                                        <label for="k-judul">Judul Kenangan</label>
                                        <input type="text" id="k-judul" name="judul" maxlength="120" placeholder="Misal: Study tour yang tak terlupakan"
                                               value="<?= e($oldK['judul']) ?>" class="<?= isset($errK['judul']) ? 'is-invalid' : '' ?>" required>
                                        <?php if (isset($errK['judul'])): ?><small class="field-error"><?= e($errK['judul']) ?></small><?php endif; ?>
                                    </div>

                                    <div class="form-group">
                                        <label for="k-cerita">Ceritamu</label>
                                        <textarea id="k-cerita" name="cerita" rows="5" maxlength="2000" data-counter="hitung-cerita"
                                                  placeholder="Ceritakan momen yang paling kamu ingat..."
                                                  class="<?= isset($errK['cerita']) ? 'is-invalid' : '' ?>" required><?= e($oldK['cerita']) ?></textarea>
                                        <small class="char-count" id="hitung-cerita">0 / 2000</small>
                                        <?php if (isset($errK['cerita'])): ?><small class="field-error"><?= e($errK['cerita']) ?></small><?php endif; ?>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-submit">Bagikan Kenangan</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-lebar-daftar" id="daftar-kenangan">
                        <h3 class="daftar-judul">Kenangan Terbaru</h3>

                        <div class="filter-kategori" aria-label="Filter kategori">
                            <a href="services.php#daftar-kenangan" class="chip <?= $filter === '' ? 'chip-aktif' : '' ?>">Semua</a>
                            <?php foreach ($kategoriOk as $k): ?>
                                <a href="services.php?kategori=<?= urlencode($k) ?>#daftar-kenangan"
                                   class="chip <?= $filter === $k ? 'chip-aktif' : '' ?>"><?= e($k) ?></a>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!$daftar): ?>
                            <p class="kosong">Belum ada kenangan di kategori ini. Ayo jadi yang pertama bercerita!</p>
                        <?php else: ?>
                            <div class="mini-grid">
                                <?php foreach ($daftar as $k): ?>
                                    <div class="mini-kenangan">
                                        <span class="badge"><?= e($k['kategori']) ?></span>
                                        <h3><?= e($k['judul']) ?></h3>
                                        <p><?= nl2br(e(mb_strimwidth($k['cerita'], 0, 200, '…'))) ?></p>
                                        <small><strong><?= e($k['nama']) ?></strong> · <?= e(tanggal_id($k['created_at'])) ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>

                <article class="service-card">
                    <div class="card-image">
                        <img src="image/graduation.jpeg" alt="Momen kelulusan BSG">
                    </div>
                    <div class="card-content">
                        <div class="card-icon">🎓</div>
                        <h2>Graduation</h2>
                        <p>
                            Momen perpisahan yang menjadi
                            kenangan berharga bagi kami.
                        </p>
                        <a href="#galeri" class="card-link">
                            Lihat Kenangan →
                        </a>
                    </div>
                </article>
            </div>

            <div class="section-heading" id="galeri">
                <p class="section-label">KENANGAN KAMI</p>
                <h2>Setiap Momen Punya Cerita</h2>
                <p>
                    Terima kasih sudah menjadi bagian dari perjalanan
                    dan cerita Generation 06.
                </p>
            </div>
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
