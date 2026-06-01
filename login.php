<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email dan password wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $email_esc = mysqli_real_escape_string($conn, $email);
        $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email_esc' LIMIT 1");

        if (mysqli_num_rows($query) == 1) {
            $user = mysqli_fetch_assoc($query);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama']    = $user['nama'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Akun dengan email tersebut tidak ditemukan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SmartParking Report</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/aksesibilitas.css">
    <script src="assets/aksesibilitas.js" defer></script>
</head>
<body>
<?php require 'aksesibilitas.php'; ?>
<main id="konten-utama"><div class="auth-wrap">
    <div class="auth-box">
        <div class="logo-text">🅿 SMARTPARKING REPORT</div>
        <h2>Masuk ke Sistem</h2>
        <p class="sub">Kabupaten Bandung Smart City</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="contoh@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-eye">
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <button type="button" class="eye-btn" onclick="togglePw('password', this)">👁</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; padding: 9px;">Masuk</button>
        </form>

        <div class="auth-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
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
