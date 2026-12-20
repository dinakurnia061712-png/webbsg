<?php
require_once 'config.php';

if (user_login()) {
    header('Location: ' . (is_admin() ? 'admin.php' : 'index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $s = $db->prepare('SELECT id, nama, email, password, role FROM users WHERE email = ?');
    $s->bind_param('s', $email);
    $s->execute();
    $u = $s->get_result()->fetch_assoc();

    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        header('Location: ' . ($u['role'] === 'admin' ? 'admin.php' : 'index.php'));
        exit;
    }
    $error = 'Email atau password salah.';
}
$sukses = flash_get('sukses');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BSG.06</title>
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
                <h1 class="login-judul">Login</h1>
                <p class="login-info">Masuk sebagai anggota atau admin.</p>

                <?php if ($sukses): ?><div class="alert alert-sukses"><?= e($sukses) ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

                <form method="POST" action="login.php">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-submit">Masuk</button>
                </form>
                <p class="login-info" style="margin-top:16px">Belum punya akun? <a href="register.php" class="card-link">Daftar</a></p>
                <p class="login-info"><a href="index.php" class="card-link">← Kembali ke beranda</a></p>
            </div>
        </div>
    </section>
</main>
<script src="js/script.js"></script>
<script src="js/app.js"></script>
</body>
</html>
