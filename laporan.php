<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';
$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "SELECT * FROM laporan WHERE user_id = '$user_id' ORDER BY waktu_laporan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan - SmartParking Report</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/aksesibilitas.css">
    <script src="assets/aksesibilitas.js" defer></script>
</head>
<body>

<?php require 'navbar.php'; ?>

<?php require 'aksesibilitas.php'; ?>

<main id="konten-utama">
<div class="wrapper">
    <div class="top-bar">
        <div class="page-title" style="margin-bottom:0">Daftar Laporan</div>
        <a href="tambah_laporan.php" class="btn btn-primary">+ Tambah Laporan</a>
    </div>
    <p class="info-text">Menampilkan semua laporan yang Anda buat.</p>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Lokasi</th>
                        <th>Waktu</th>
                        <th>Kendaraan</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th>Bukti Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) == 0): ?>
                        <tr><td colspan="8" style="text-align:center; color:#aaa; padding:20px;">Belum ada laporan. <a href="tambah_laporan.php">Tambah sekarang</a>.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['waktu_laporan'])) ?></td>
                            <td><?= $row['jumlah_kendaraan'] ?></td>
                            <td>
                                <span class="badge badge-<?= $row['status_pelanggaran'] ?>">
                                    <?= ucfirst($row['status_pelanggaran']) ?>
                                </span>
                            </td>
                            <td style="max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?= htmlspecialchars($row['deskripsi']) ?>
                            </td>
                            <td>
                                <?php if ($row['foto_bukti'] && file_exists("uploads/" . $row['foto_bukti'])): ?>
                                    <a href="uploads/<?= $row['foto_bukti'] ?>" target="_blank">
                                        <img src="uploads/<?= $row['foto_bukti'] ?>" class="foto-kecil" alt="foto">
                                    </a>
                                <?php else: ?>
                                    <span style="color:#aaa; font-size:11px;">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space:nowrap;">
                                <a href="edit_laporan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus_laporan.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus laporan ini?')">Hapus</a>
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
