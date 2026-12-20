<?php
require_once 'config.php';
wajib_admin();

$konfig = [
    'anggota'  => ['label' => 'Anggota',  'kolom' => ['id', 'nama', 'jabatan', 'asal', 'motto']],
    'pesan'    => ['label' => 'Pesan',    'kolom' => ['id', 'nama', 'email', 'pesan', 'created_at']],
    'kenangan' => ['label' => 'Kenangan', 'kolom' => ['id', 'nama', 'judul', 'kategori', 'cerita', 'created_at']],
    'users'    => ['label' => 'Akun',     'kolom' => ['id', 'nama', 'email', 'role', 'created_at']],
];
$tabel = $_GET['tabel'] ?? ($_POST['tabel'] ?? 'anggota');
if (!isset($konfig[$tabel])) $tabel = 'anggota';

$errA = [];
$oldA = ['nama' => '', 'jabatan' => 'Anggota', 'asal' => '', 'motto' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);

        if ($tabel === 'users' && $id === (int)user_login()['id']) {
            flash_set('sukses', 'Akun admin yang sedang dipakai tidak bisa dihapus.');
        } else {
            $s = $db->prepare("DELETE FROM $tabel WHERE id = ?");
            $s->bind_param('i', $id);
            $s->execute();
            flash_set('sukses', 'Data berhasil dihapus.');
        }
        header('Location: admin.php?tabel=' . urlencode($tabel));
        exit;
    }

    if ($aksi === 'tambah_anggota') {
        foreach (['nama', 'jabatan', 'asal', 'motto'] as $f) {
            $oldA[$f] = trim($_POST[$f] ?? '');
        }

        if ($oldA['nama'] === '' || mb_strlen($oldA['nama']) < 3 || mb_strlen($oldA['nama']) > 100) $errA['nama'] = 'Nama harus 3–100 karakter.';
        if ($oldA['jabatan'] === '' || mb_strlen($oldA['jabatan']) > 50) $errA['jabatan'] = 'Jabatan wajib diisi, maksimal 50 karakter.';
        if (mb_strlen($oldA['asal']) > 100) $errA['asal'] = 'Asal maksimal 100 karakter.';
        if (mb_strlen($oldA['motto']) > 150) $errA['motto'] = 'Motto maksimal 150 karakter.';

        if (!$errA) {
            $asal  = $oldA['asal']  === '' ? null : $oldA['asal'];
            $motto = $oldA['motto'] === '' ? null : $oldA['motto'];
            $s = $db->prepare('INSERT INTO anggota (nama, jabatan, asal, motto) VALUES (?, ?, ?, ?)');
            $s->bind_param('ssss', $oldA['nama'], $oldA['jabatan'], $asal, $motto);
            $s->execute();

            flash_set('sukses', 'Anggota baru berhasil ditambahkan.');
            header('Location: admin.php?tabel=anggota');
            exit;
        }
    }
}

$kolom = $konfig[$tabel]['kolom'];
$data  = $db->query('SELECT ' . implode(', ', $kolom) . " FROM $tabel ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$sukses = flash_get('sukses');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - BSG.06</title>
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
            <span class="brand-title">PANEL ADMIN<br>BSG.06</span>
        </a>
        <a href="logout.php" class="btn btn-primary nav-button">Keluar</a>
    </div>
</header>

<main>
    <section class="section">
        <div class="container">
            <div class="section-heading">
                <h1>Kelola Data</h1>
                <p>Tambah, ubah, atau hapus data yang tampil di website.</p>
            </div>

            <?php if ($sukses): ?><div class="alert alert-sukses" role="status"><?= e($sukses) ?></div><?php endif; ?>

            <nav class="admin-tab" aria-label="Pilih tabel">
                <?php foreach ($konfig as $nama => $c): ?>
                    <a href="admin.php?tabel=<?= e($nama) ?>" class="chip <?= $tabel === $nama ? 'chip-aktif' : '' ?>"><?= e($c['label']) ?></a>
                <?php endforeach; ?>
            </nav>

            <?php if ($tabel === 'anggota'): ?>
                <div class="admin-kotak">
                    <h2 class="admin-sub">Tambah anggota</h2>
                    <?php if ($errA): ?><div class="alert alert-error" role="alert">Periksa kembali isian formulir.</div><?php endif; ?>
                    <form method="POST" action="admin.php?tabel=anggota" class="admin-form-baris">
                        <?= csrf_field() ?>
                        <input type="hidden" name="aksi" value="tambah_anggota">
                        <input type="hidden" name="tabel" value="anggota">

                        <div class="form-group">
                            <label for="a-nama">Nama</label>
                            <input type="text" id="a-nama" name="nama" maxlength="100" value="<?= e($oldA['nama']) ?>" required>
                            <?php if (isset($errA['nama'])): ?><small class="field-error"><?= e($errA['nama']) ?></small><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="a-jabatan">Jabatan</label>
                            <input type="text" id="a-jabatan" name="jabatan" maxlength="50" value="<?= e($oldA['jabatan']) ?>" required>
                            <?php if (isset($errA['jabatan'])): ?><small class="field-error"><?= e($errA['jabatan']) ?></small><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="a-asal">Asal</label>
                            <input type="text" id="a-asal" name="asal" maxlength="100" value="<?= e($oldA['asal']) ?>">
                            <?php if (isset($errA['asal'])): ?><small class="field-error"><?= e($errA['asal']) ?></small><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="a-motto">Motto</label>
                            <input type="text" id="a-motto" name="motto" maxlength="150" value="<?= e($oldA['motto']) ?>">
                            <?php if (isset($errA['motto'])): ?><small class="field-error"><?= e($errA['motto']) ?></small><?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </form>
                </div>
            <?php endif; ?>

            <h2 class="admin-sub"><?= e($konfig[$tabel]['label']) ?> (<?= count($data) ?> data)</h2>

            <?php if (!$data): ?>
                <p class="kosong">Belum ada data di tabel ini.</p>
            <?php else: ?>
                <div class="admin-scroll">
                    <table class="admin-tabel">
                        <thead>
                            <tr>
                                <?php foreach ($kolom as $k): ?><th><?= e(ucfirst(str_replace('_', ' ', $k))) ?></th><?php endforeach; ?>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $baris): ?>
                                <tr>
                                    <?php foreach ($kolom as $k): ?>
                                        <td>
                                            <?php if ($k === 'created_at'): ?>
                                                <?= e(tanggal_id($baris[$k])) ?>
                                            <?php else: ?>
                                                <?= e(mb_strimwidth((string)$baris[$k], 0, 70, '…')) ?>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                    <td class="admin-aksi">
                                        <a href="edit.php?tabel=<?= e($tabel) ?>&amp;id=<?= (int)$baris['id'] ?>" class="admin-btn admin-btn-edit">Edit</a>
                                        <form method="POST" action="admin.php?tabel=<?= e($tabel) ?>" onsubmit="return confirm('Hapus data ini? Tindakan ini tidak bisa dibatalkan.');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="tabel" value="<?= e($tabel) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$baris['id'] ?>">
                                            <button type="submit" class="admin-btn admin-btn-hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script src="js/script.js"></script>
<script src="js/app.js"></script>
</body>
</html>
