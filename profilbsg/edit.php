<?php
require_once 'config.php';
wajib_admin();

$konfig = [
    'anggota' => ['label' => 'Anggota', 'field' => [
        'nama'    => ['label' => 'Nama',    'tipe' => 'text', 'max' => 100, 'wajib' => true],
        'jabatan' => ['label' => 'Jabatan', 'tipe' => 'text', 'max' => 50,  'wajib' => true],
        'asal'    => ['label' => 'Asal',    'tipe' => 'text', 'max' => 100, 'wajib' => false],
        'motto'   => ['label' => 'Motto',   'tipe' => 'text', 'max' => 150, 'wajib' => false],
    ]],
    'pesan' => ['label' => 'Pesan', 'field' => [
        'nama'  => ['label' => 'Nama',  'tipe' => 'text',     'max' => 100,  'wajib' => true],
        'email' => ['label' => 'Email', 'tipe' => 'email',    'max' => 100,  'wajib' => true],
        'pesan' => ['label' => 'Pesan', 'tipe' => 'textarea', 'max' => 1000, 'wajib' => true],
    ]],
    'kenangan' => ['label' => 'Kenangan', 'field' => [
        'nama'     => ['label' => 'Nama',     'tipe' => 'text',     'max' => 100,  'wajib' => true],
        'judul'    => ['label' => 'Judul',    'tipe' => 'text',     'max' => 120,  'wajib' => true],
        'kategori' => ['label' => 'Kategori', 'tipe' => 'select',   'max' => 30,   'wajib' => true, 'opsi' => daftar_kategori()],
        'cerita'   => ['label' => 'Cerita',   'tipe' => 'textarea', 'max' => 2000, 'wajib' => true],
    ]],
    'users' => ['label' => 'Akun', 'field' => [
        'nama'  => ['label' => 'Nama',  'tipe' => 'text',   'max' => 100, 'wajib' => true],
        'email' => ['label' => 'Email', 'tipe' => 'email',  'max' => 100, 'wajib' => true],
        'role'  => ['label' => 'Role',  'tipe' => 'select', 'max' => 10,  'wajib' => true, 'opsi' => ['admin', 'anggota']],
    ]],
];

$tabel = $_GET['tabel'] ?? ($_POST['tabel'] ?? '');
if (!isset($konfig[$tabel])) {
    header('Location: admin.php');
    exit;
}
$id    = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));
$field = $konfig[$tabel]['field'];

$s = $db->prepare("SELECT * FROM $tabel WHERE id = ?");
$s->bind_param('i', $id);
$s->execute();
$baris = $s->get_result()->fetch_assoc();
if (!$baris) {
    flash_set('sukses', 'Data tidak ditemukan.');
    header('Location: admin.php?tabel=' . urlencode($tabel));
    exit;
}

$err = [];
$nilai = [];
foreach ($field as $k => $f) $nilai[$k] = (string)$baris[$k];
$passBaru = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();

    foreach ($field as $k => $f) {
        $nilai[$k] = trim($_POST[$k] ?? '');
        $v = $nilai[$k];

        if ($f['wajib'] && $v === '') {
            $err[$k] = $f['label'] . ' wajib diisi.';
        } elseif (mb_strlen($v) > $f['max']) {
            $err[$k] = $f['label'] . ' maksimal ' . $f['max'] . ' karakter.';
        } elseif ($f['tipe'] === 'email' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $err[$k] = 'Format email tidak valid.';
        } elseif ($f['tipe'] === 'select' && !in_array($v, $f['opsi'], true)) {
            $err[$k] = 'Pilihan tidak valid.';
        }
    }

    if ($tabel === 'users') {
        // admin tidak boleh menurunkan role akunnya sendiri
        if ($id === (int)user_login()['id']) $nilai['role'] = 'admin';

        $passBaru = $_POST['password'] ?? '';
        if ($passBaru !== '' && mb_strlen($passBaru) < 6) $err['password'] = 'Password minimal 6 karakter.';

        if (!isset($err['email'])) {
            $c = $db->prepare('SELECT id FROM users WHERE email = ? AND id <> ?');
            $c->bind_param('si', $nilai['email'], $id);
            $c->execute();
            if ($c->get_result()->num_rows > 0) $err['email'] = 'Email sudah dipakai akun lain.';
        }
    }

    if (!$err) {
        $kolom  = array_keys($field);
        $params = array_values($nilai);
        $tipe   = str_repeat('s', count($kolom));

        if ($tabel === 'users' && $passBaru !== '') {
            $kolom[]  = 'password';
            $params[] = password_hash($passBaru, PASSWORD_DEFAULT);
            $tipe    .= 's';
        }

        $set = implode(', ', array_map(fn($k) => "$k = ?", $kolom));
        $params[] = $id;
        $tipe    .= 'i';

        $u = $db->prepare("UPDATE $tabel SET $set WHERE id = ?");
        $u->bind_param($tipe, ...$params);
        $u->execute();

        // kalau admin mengubah namanya sendiri, perbarui session
        if ($tabel === 'users' && $id === (int)user_login()['id']) {
            $_SESSION['user']['nama'] = $nilai['nama'];
        }

        flash_set('sukses', 'Data berhasil diubah.');
        header('Location: admin.php?tabel=' . urlencode($tabel));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - BSG.06</title>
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
    <section class="section contact">
        <div class="container login-wrap">
            <div class="contact-form">
                <h1 class="login-judul">Edit <?= e($konfig[$tabel]['label']) ?> #<?= (int)$id ?></h1>
                <p class="login-info">Ubah data lalu simpan.</p>

                <?php if ($err): ?><div class="alert alert-error" role="alert">Periksa kembali isian formulir.</div><?php endif; ?>

                <form method="POST" action="edit.php?tabel=<?= e($tabel) ?>&amp;id=<?= (int)$id ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="tabel" value="<?= e($tabel) ?>">
                    <input type="hidden" name="id" value="<?= (int)$id ?>">

                    <?php foreach ($field as $k => $f): ?>
                        <div class="form-group">
                            <label for="f-<?= e($k) ?>"><?= e($f['label']) ?></label>

                            <?php if ($f['tipe'] === 'textarea'): ?>
                                <textarea id="f-<?= e($k) ?>" name="<?= e($k) ?>" rows="5" maxlength="<?= (int)$f['max'] ?>"><?= e($nilai[$k]) ?></textarea>

                            <?php elseif ($f['tipe'] === 'select'): ?>
                                <select id="f-<?= e($k) ?>" name="<?= e($k) ?>">
                                    <?php foreach ($f['opsi'] as $o): ?>
                                        <option value="<?= e($o) ?>" <?= $nilai[$k] === $o ? 'selected' : '' ?>><?= e($o) ?></option>
                                    <?php endforeach; ?>
                                </select>

                            <?php else: ?>
                                <input type="<?= e($f['tipe']) ?>" id="f-<?= e($k) ?>" name="<?= e($k) ?>" maxlength="<?= (int)$f['max'] ?>" value="<?= e($nilai[$k]) ?>">
                            <?php endif; ?>

                            <?php if (isset($err[$k])): ?><small class="field-error"><?= e($err[$k]) ?></small><?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($tabel === 'users'): ?>
                        <div class="form-group">
                            <label for="f-password">Password baru (kosongkan jika tidak diganti)</label>
                            <input type="password" id="f-password" name="password">
                            <?php if (isset($err['password'])): ?><small class="field-error"><?= e($err['password']) ?></small><?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="admin-form-aksi">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="admin.php?tabel=<?= e($tabel) ?>" class="admin-batal">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<script src="js/script.js"></script>
</body>
</html>
