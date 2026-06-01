<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require 'koneksi.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $konfirm  = trim($_POST['konfirmasi']);

    if (empty($nama) || empty($email) || empty($password) || empty($konfirm)) {
        $error = "Semua field wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirm) {
        $error = "Konfirmasi password tidak sesuai.";
    } else {
        $email_esc = mysqli_real_escape_string($conn, $email);
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email_esc'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar, gunakan email lain.";
        } else {
            $nama_esc = mysqli_real_escape_string($conn, $nama);
            $hash     = password_hash($password, PASSWORD_DEFAULT);
            $insert   = mysqli_query($conn, "INSERT INTO users (nama, email, password) VALUES ('$nama_esc', '$email_esc', '$hash')");

            if ($insert) {
                $success = "Akun berhasil dibuat! Silakan <a href='login.php'>login</a>.";
            } else {
                $error = "Terjadi kesalahan, coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SmartParking Report</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/aksesibilitas.css">
    <script src="assets/aksesibilitas.js" defer></script>
</head>
<body>
<?php require 'aksesibilitas.php'; ?>
<main id="konten-utama"><div class="auth-wrap">
    <div class="auth-box">
        <div class="logo-text">🅿 SMARTPARKING REPORT</div>
        <h2>Buat Akun Baru</h2>
        <p class="sub">Registrasi Operator Sistem</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama operator" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="contoh@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Password <small style="color:#888">(min. 6 karakter)</small></label>
                <div class="input-eye">
                    <input type="password" id="pw1" name="password" placeholder="••••••••" required>
                    <button type="button" class="eye-btn" onclick="togglePw('pw1', this)">👁</button>
                </div>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <div class="input-eye">
                    <input type="password" id="pw2" name="konfirmasi" placeholder="••••••••" required>
                    <button type="button" class="eye-btn" onclick="togglePw('pw2', this)">👁</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; padding: 9px;">Daftar</button>
        </form>

        <div class="auth-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</div>
<style>
.input-eye { position: relative; display: flex; align-items: center; }
.input-eye input { flex: 1; padding-right: 38px; }
.eye-btn {
    position: absolute;
    right: 8px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 15px;
    color: #888;
    padding: 0;
    line-height: 1;
}
</style>
<script>
function togglePw(id, btn) {
    var input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁';
    }
}
</script>
</body>
</html>
