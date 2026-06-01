<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

$user_id = $_SESSION['user_id'];
$error   = '';
$success = '';

if (!isset($_GET['id'])) {
    header("Location: laporan.php");
    exit;
}

$id_laporan = (int) $_GET['id'];
$data_lama  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM laporan WHERE id = '$id_laporan' AND user_id = '$user_id'"));

if (!$data_lama) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='laporan.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lokasi        = trim($_POST['lokasi']);
    $waktu_laporan = trim($_POST['waktu_laporan']);
    $jumlah        = (int) $_POST['jumlah_kendaraan'];
    $deskripsi     = trim($_POST['deskripsi']);

    if (empty($lokasi) || empty($waktu_laporan) || empty($deskripsi) || $jumlah <= 0) {
        $error = "Semua field wajib diisi dengan benar.";
    } else {
        
        if ($jumlah >= 1 && $jumlah <= 5) {
            $status = 'ringan';
        } elseif ($jumlah >= 6 && $jumlah <= 15) {
            $status = 'sedang';
        } else {
            $status = 'berat';
        }

        $foto_baru = $data_lama['foto_bukti']; 

        
        if (!empty($_FILES['foto_bukti']['name'])) {
            $foto_ext  = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
            $allowed   = ['jpg', 'jpeg', 'png'];

            if (!in_array($foto_ext, $allowed)) {
                $error = "Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.";
            } else {
                $nama_file = time() . '_' . uniqid() . '.' . $foto_ext;
                $tujuan    = "uploads/" . $nama_file;

                if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $tujuan)) {
                    
                    if (file_exists("uploads/" . $data_lama['foto_bukti'])) {
                        unlink("uploads/" . $data_lama['foto_bukti']);
                    }
                    $foto_baru = $nama_file;
                } else {
                    $error = "Gagal mengupload foto baru.";
                }
            }
        }

        if (empty($error)) {
            $lokasi_esc    = mysqli_real_escape_string($conn, $lokasi);
            $deskripsi_esc = mysqli_real_escape_string($conn, $deskripsi);

            $update = mysqli_query($conn, "UPDATE laporan SET
                lokasi = '$lokasi_esc',
                waktu_laporan = '$waktu_laporan',
                jumlah_kendaraan = '$jumlah',
                status_pelanggaran = '$status',
                deskripsi = '$deskripsi_esc',
                foto_bukti = '$foto_baru'
                WHERE id = '$id_laporan' AND user_id = '$user_id'");

            if ($update) {
                $success = "Laporan berhasil diperbarui.";
                
                $data_lama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM laporan WHERE id = '$id_laporan'"));
            } else {
                $error = "Gagal memperbarui laporan.";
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
    <title>Edit Laporan - SmartParking Report</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/aksesibilitas.css">
    <script src="assets/aksesibilitas.js" defer></script>
</head>
<body>

<?php require 'navbar.php'; ?>

<?php require 'aksesibilitas.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="page-title">Edit Laporan</div>
    <p class="info-text">Perbarui data laporan sesuai kondisi terkini.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="edit_laporan.php?id=<?= $id_laporan ?>" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>Lokasi Kejadian</label>
                    <input type="text" name="lokasi" value="<?= htmlspecialchars($data_lama['lokasi']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Waktu Laporan</label>
                    <input type="datetime-local" name="waktu_laporan"
                        value="<?= date('Y-m-d\TH:i', strtotime($data_lama['waktu_laporan'])) ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah Kendaraan</label>
                    <input type="number" name="jumlah_kendaraan" min="1" value="<?= $data_lama['jumlah_kendaraan'] ?>" required>
                    <small style="color:#888; font-size:11px;">1–5: Ringan | 6–15: Sedang | &gt;15: Berat</small>
                </div>
                <div class="form-group">
                    <label>Foto Bukti Baru <small style="color:#888">(kosongkan jika tidak ganti)</small></label>
                    <input type="file" name="foto_bukti" accept=".jpg,.jpeg,.png">
                    <?php if ($data_lama['foto_bukti']): ?>
                        <div style="margin-top:8px;">
                            <small style="color:#666;">Foto saat ini:</small><br>
                            <img src="uploads/<?= $data_lama['foto_bukti'] ?>" style="width:80px; height:60px; object-fit:cover; border:1px solid #ddd; border-radius:3px; margin-top:4px;">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Kondisi</label>
                <textarea name="deskripsi"><?= htmlspecialchars($data_lama['deskripsi']) ?></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="laporan.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

</div>
</main>
<?php require 'footer.php'; ?>
</body>
</html>
