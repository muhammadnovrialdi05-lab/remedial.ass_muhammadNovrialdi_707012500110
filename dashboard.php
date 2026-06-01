<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

$user_id = $_SESSION['user_id'];

$total   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM laporan WHERE user_id = '$user_id'"))['jml'];
$ringan  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM laporan WHERE user_id = '$user_id' AND status_pelanggaran = 'ringan'"))['jml'];
$sedang  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM laporan WHERE user_id = '$user_id' AND status_pelanggaran = 'sedang'"))['jml'];
$berat   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM laporan WHERE user_id = '$user_id' AND status_pelanggaran = 'berat'"))['jml'];

$terbaru = mysqli_query($conn, "SELECT * FROM laporan WHERE user_id = '$user_id' ORDER BY waktu_laporan DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SmartParking Report</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/aksesibilitas.css">
    <script src="assets/aksesibilitas.js" defer></script>
</head>
<body>

<?php require 'navbar.php'; ?>

<?php require 'aksesibilitas.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="page-title">Dashboard</div>
    <p class="info-text">Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>. Berikut ringkasan laporan Anda.</p>

    <div class="stats-grid">
        <div class="stat-box">
            <div class="label">Total Laporan</div>
            <div class="angka"><?= $total ?></div>
        </div>
        <div class="stat-box ringan">
            <div class="label">Pelanggaran Ringan</div>
            <div class="angka"><?= $ringan ?></div>
        </div>
        <div class="stat-box sedang">
            <div class="label">Pelanggaran Sedang</div>
            <div class="angka"><?= $sedang ?></div>
        </div>
        <div class="stat-box berat">
            <div class="label">Pelanggaran Berat</div>
            <div class="angka"><?= $berat ?></div>
        </div>
    </div>

    <div class="card">
        <div class="top-bar">
            <strong>Laporan Terbaru</strong>
            <a href="laporan.php" class="btn btn-primary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Lokasi</th>
                        <th>Waktu</th>
                        <th>Kendaraan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($terbaru) == 0): ?>
                        <tr><td colspan="5" style="text-align:center; color:#aaa; padding: 20px;">Belum ada laporan.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($terbaru)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['waktu_laporan'])) ?></td>
                            <td><?= $row['jumlah_kendaraan'] ?> kendaraan</td>
                            <td>
                                <span class="badge badge-<?= $row['status_pelanggaran'] ?>">
                                    <?= ucfirst($row['status_pelanggaran']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
</main>
<?php require 'footer.php'; ?>
</body>
</html>
