<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: lihat_laporan.php");
    exit;
}

$id = $_GET['id'];

// Hapus laporan berdasarkan ID dan pelapor
$query = $koneksi->prepare("DELETE FROM laporan_kriminal WHERE id = ? AND pelapor = ?");
$query->bind_param("is", $id, $_SESSION['username']);

if ($query->execute()) {
    header("Location: lihat_laporan.php");
} else {
    echo "Gagal menghapus laporan.";
}
?>
