<?php
require_once 'config.php';
wajib_login();

$uid  = (int)user_login()['id'];
$err  = '';
$edit = (int)($_GET['edit'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);

    if ($aksi === 'hapus') {
        $s = $db->prepare('DELETE FROM pesan WHERE id = ? AND user_id = ?');
        $s->bind_param('ii', $id, $uid);
        $s->execute();
        flash_set('sukses', 'Pesan dihapus.');
        header('Location: pesan_saya.php');
        exit;
    }

    if ($aksi === 'ubah') {
        $isi = trim($_POST['pesan'] ?? '');
        if (mb_strlen($isi) < 10 || mb_strlen($isi) > 1000) {
            $err  = 'Pesan harus 10–1000 karakter.';
            $edit = $id;
        } else {
            $s = $db->prepare('UPDATE pesan SET pesan = ? WHERE id = ? AND user_id = ?');
            $s->bind_param('sii', $isi, $id, $uid);
            $s->execute();
            flash_set('sukses', 'Pesan berhasil diubah.');
            header('Location: pesan_saya.php');
            exit;
        }
    }
}

$s = $db->prepare('SELECT id, pesan, created_at FROM pesan WHERE user_id = ? ORDER BY id DESC');
$s->bind_param('i', $uid);
$s->execute();
$daftar = $s->get_result()->fetch_all(MYSQLI_ASSOC);
$sukses = flash_get('sukses');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Saya - BSG.06</title>
    <link rel="icon" type="image/png" href="image/logobulatBSG1.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/tambahan.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<header class="navbar">
    <div class="container navbar-content">
        <a class="nav-brand" href="index.php">
            <img src="image/logobulatBSG1.png" alt="Logo BSG">
            <span class="brand-title">BEST SOLIDARITY<br>OF GENERATION 06</span>
        </a>
        <a href="logout.php" class="btn btn-primary nav-button">Keluar</a>
    </div>
</header>

<main>
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <h1>Pesan Saya</h1>
                <p>Halo, <?= e(user_login()['nama']) ?>. Ubah atau hapus pesan yang pernah kamu kirim.</p>
            </div>

            <?php if ($sukses): ?><div class="alert alert-sukses"><?= e($sukses) ?></div><?php endif; ?>
            <?php if ($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

            <?php if (!$daftar): ?>
                <p class="kosong">Kamu belum mengirim pesan. <a href="contact.php" class="card-link">Kirim sekarang →</a></p>
            <?php else: ?>
                <div class="pesan-grid">
                    <?php foreach ($daftar as $p): ?>
                        <article class="pesan-card">
                            <?php if ($edit === (int)$p['id']): ?>
                                <form method="POST" action="pesan_saya.php">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="aksi" value="ubah">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <div class="form-group">
                                        <textarea name="pesan" rows="4" maxlength="1000" required><?= e($p['pesan']) ?></textarea>
                                    </div>
                                    <div class="admin-form-aksi">
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                        <a href="pesan_saya.php" class="admin-batal">Batal</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <p class="pesan-isi">“<?= nl2br(e($p['pesan'])) ?>”</p>
                                <p class="pesan-meta"><?= e(tanggal_id($p['created_at'])) ?></p>
                                <div class="admin-aksi">
                                    <a href="pesan_saya.php?edit=<?= (int)$p['id'] ?>" class="admin-btn admin-btn-edit">Edit</a>
                                    <form method="POST" action="pesan_saya.php" onsubmit="return confirm('Hapus pesan ini?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                        <button type="submit" class="admin-btn admin-btn-hapus">Hapus</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <p class="login-info" style="text-align:center;margin-top:28px"><a href="index.php" class="card-link">← Kembali ke beranda</a></p>
        </div>
    </section>
</main>
<script src="js/script.js"></script>
<script src="js/app.js"></script>
</body>
</html>
