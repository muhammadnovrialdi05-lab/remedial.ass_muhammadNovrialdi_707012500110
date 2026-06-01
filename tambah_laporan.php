<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id         = $_SESSION['user_id'];
    $lokasi          = trim($_POST['lokasi']);
    $waktu_laporan   = trim($_POST['waktu_laporan']);
    $jumlah          = (int) $_POST['jumlah_kendaraan'];
    $deskripsi       = trim($_POST['deskripsi']);

    
    if (empty($lokasi) || empty($waktu_laporan) || empty($deskripsi) || $jumlah <= 0) {
        $error = "Semua field wajib diisi dengan benar.";
    } elseif (empty($_FILES['foto_bukti']['name'])) {
        $error = "Foto bukti wajib diupload.";
    } else {
        
        if ($jumlah >= 1 && $jumlah <= 5) {
            $status = 'ringan';
        } elseif ($jumlah >= 6 && $jumlah <= 15) {
            $status = 'sedang';
        } else {
            $status = 'berat';
        }

        
        $foto_nama  = $_FILES['foto_bukti']['name'];
        $foto_tmp   = $_FILES['foto_bukti']['tmp_name'];
        $foto_ext   = strtolower(pathinfo($foto_nama, PATHINFO_EXTENSION));
        $allowed    = ['jpg', 'jpeg', 'png'];

        if (!in_array($foto_ext, $allowed)) {
            $error = "Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.";
        } else {
            $nama_file = time() . '_' . uniqid() . '.' . $foto_ext;
            $tujuan    = "uploads/" . $nama_file;

            if (move_uploaded_file($foto_tmp, $tujuan)) {
                $lokasi_esc    = mysqli_real_escape_string($conn, $lokasi);
                $deskripsi_esc = mysqli_real_escape_string($conn, $deskripsi);

                $insert = mysqli_query($conn, "INSERT INTO laporan (user_id, lokasi, waktu_laporan, jumlah_kendaraan, status_pelanggaran, deskripsi, foto_bukti)
                    VALUES ('$user_id', '$lokasi_esc', '$waktu_laporan', '$jumlah', '$status', '$deskripsi_esc', '$nama_file')");

                if ($insert) {
                    $success = "Laporan berhasil ditambahkan.";
                } else {
                    $error = "Gagal menyimpan laporan ke database.";
                }
            } else {
                $error = "Gagal mengupload foto.";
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
    <title>Tambah Laporan - SmartParking Report</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/aksesibilitas.css">
    <script src="assets/aksesibilitas.js" defer></script>
</head>
<body>

<?php require 'navbar.php'; ?>

<?php require 'aksesibilitas.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="page-title">Tambah Laporan Parkir Liar</div>
    <p class="info-text">Isi formulir di bawah ini sesuai kondisi di lapangan.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?> <a href="laporan.php">Lihat daftar laporan</a>.</div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="tambah_laporan.php" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>Lokasi Kejadian</label>
                    <input type="text" name="lokasi" placeholder="cth: Pasar Baleendah, RSUD, Sekolah SMA 1..." value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Waktu Laporan</label>
                    <input type="datetime-local" name="waktu_laporan" value="<?= $_POST['waktu_laporan'] ?? '' ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah Kendaraan Parkir Liar</label>
                    <input type="number" name="jumlah_kendaraan" min="1" placeholder="Contoh: 10" value="<?= $_POST['jumlah_kendaraan'] ?? '' ?>" required>
                    <small style="color:#888; font-size:11px;">1–5: Ringan | 6–15: Sedang | &gt;15: Berat</small>
                </div>
                <div class="form-group">
                    <label>Foto Bukti <small style="color:#888">(jpg/jpeg/png)</small></label>
                    <input type="file" name="foto_bukti" accept=".jpg,.jpeg,.png" required>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Kondisi Lapangan</label>
                <textarea name="deskripsi" placeholder="Jelaskan kondisi parkir liar yang ditemukan..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                <a href="laporan.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

</div>
</main>
<?php require 'footer.php'; ?>
</body>
</html>
