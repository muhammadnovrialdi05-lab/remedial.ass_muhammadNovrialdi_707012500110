<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $id_laporan = (int) $_GET['id'];

    $query_cek = mysqli_query($conn, "SELECT foto_bukti FROM laporan WHERE id = '$id_laporan' AND user_id = '$user_id'");

    if (mysqli_num_rows($query_cek) > 0) {
        $data = mysqli_fetch_assoc($query_cek);
        $foto_lama = $data['foto_bukti'];

        $query_hapus = mysqli_query($conn, "DELETE FROM laporan WHERE id = '$id_laporan' AND user_id = '$user_id'");

        if ($query_hapus) {
            if ($foto_lama && file_exists("uploads/" . $foto_lama)) {
                unlink("uploads/" . $foto_lama);
            }
            echo "<script>alert('Laporan berhasil dihapus!'); window.location='laporan.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus laporan!'); window.location='laporan.php';</script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location='laporan.php';</script>";
    }
} else {
    header("Location: laporan.php");
}
?>
