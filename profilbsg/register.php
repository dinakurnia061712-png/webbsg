<?php
require_once 'config.php';

$err = [];
$old = ['nama' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $old['nama']  = trim($_POST['nama'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $pass         = $_POST['password'] ?? '';

    if (mb_strlen($old['nama']) < 3 || mb_strlen($old['nama']) > 100) $err['nama'] = 'Nama harus 3–100 karakter.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 100) $err['email'] = 'Format email tidak valid.';
    if (mb_strlen($pass) < 6) $err['password'] = 'Password minimal 6 karakter.';

    if (!$err) {
        $s = $db->prepare('SELECT id FROM users WHERE email = ?');
        $s->bind_param('s', $old['email']);
        $s->execute();
        if ($s->get_result()->num_rows > 0) $err['email'] = 'Email sudah terdaftar.';
    }

    if (!$err) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $s = $db->prepare('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
        $s->bind_param('sss', $old['nama'], $old['email'], $hash);
        $s->execute();
        flash_set('sukses', 'Pendaftaran berhasil. Silakan login.');
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - BSG.06</title>
    <link rel="icon" type="image/png" href="image/logobulatBSG1.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/tambahan.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<main>
    <section class="section contact">
        <div class="container login-wrap">
            <div class="contact-form">
                <h1 class="login-judul">Daftar Akun</h1>
                <p class="login-info">Buat akun untuk mengirim pesan &amp; kesan.</p>

                <form method="POST" action="register.php">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" maxlength="100" value="<?= e($old['nama']) ?>" required>
                        <?php if (isset($err['nama'])): ?><small class="field-error"><?= e($err['nama']) ?></small><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" maxlength="100" value="<?= e($old['email']) ?>" required>
                        <?php if (isset($err['email'])): ?><small class="field-error"><?= e($err['email']) ?></small><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        <?php if (isset($err['password'])): ?><small class="field-error"><?= e($err['password']) ?></small><?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary btn-submit">Daftar</button>
                </form>
                <p class="login-info" style="margin-top:16px">Sudah punya akun? <a href="login.php" class="card-link">Login</a></p>
                <p class="login-info"><a href="index.php" class="card-link">← Kembali ke beranda</a></p>
            </div>
        </div>
    </section>
</main>
<script src="js/script.js"></script>
<script src="js/app.js"></script>
</body>
</html>
