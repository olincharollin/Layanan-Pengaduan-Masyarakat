<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "polres_bengkayang");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data laporan
$query = mysqli_query($koneksi, "SELECT * FROM laporan_kriminal WHERE id = $id AND user_id = {$_SESSION['user_id']}");
$laporan = mysqli_fetch_assoc($query);

if (!$laporan) {
    echo "Laporan tidak ditemukan atau Anda tidak memiliki akses.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <a href="user_dashboard.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>

        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Detail Laporan: <?= htmlspecialchars($laporan['judul']) ?></h5>
            </div>
            <div class="card-body">
                <p><strong>Judul:</strong> <?= htmlspecialchars($laporan['judul']) ?></p>
                <p><strong>Isi Laporan:</strong> <?= nl2br(htmlspecialchars($laporan['isi'])) ?></p>
                <p><strong>Lokasi Kejadian:</strong> <?= htmlspecialchars($laporan['lokasi']) ?></p>
                <p><strong>Kategori:</strong> <?= htmlspecialchars($laporan['kategori']) ?></p>
                <p><strong>Status Laporan:</strong> <?= htmlspecialchars($laporan['status']) ?></p>
                <p><strong>Tanggal Kejadian:</strong> <?= date('d/m/Y', strtotime($laporan['tanggal_kejadian'])) ?></p>
                <p><strong>Tanggal Lapor:</strong> <?= date('d/m/Y H:i', strtotime($laporan['tanggal_lapor'])) ?></p>

                <?php if (!empty($laporan['foto_bukti'])): ?>
                    <div class="mt-3">
                        <strong>Foto Bukti:</strong><br>
                        <a href="<?= htmlspecialchars($laporan['foto_bukti']) ?>" target="_blank">
                            <img src="<?= htmlspecialchars($laporan['foto_bukti']) ?>" class="img-fluid rounded border" style="max-width: 400px;" alt="Bukti Laporan">
                        </a>
                    </div>
                <?php endif; ?>

                <hr>

                <?php if (!empty($laporan['deskripsi_admin'])): ?>
                    <div class="alert alert-info mt-4">
                        <strong>Pesan dari Admin:</strong><br>
                        <?= nl2br(htmlspecialchars($laporan['deskripsi_admin'])) ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mt-4">
                        Belum ada tanggapan dari admin.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
