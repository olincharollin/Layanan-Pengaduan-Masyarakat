<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$pelapor = $_SESSION['username'];
$query = $koneksi->prepare("SELECT * FROM laporan_kriminal WHERE pelapor = ? ORDER BY tanggal_lapor DESC");
$query->bind_param("s", $pelapor);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="mb-4 text-center">Laporan Kriminal Saya</h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal Kejadian</th>
                            <th>Tanggal Lapor</th>
                            <th>Status</th>
                            <th>Foto Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                <td><?php echo htmlspecialchars($row['tanggal_kejadian']); ?></td>
                                <td><?php echo htmlspecialchars($row['tanggal_lapor']); ?></td>
                                <td>
                                    <span class="badge 
                                        <?php 
                                            if ($row['status'] == 'Diproses') echo 'bg-warning';
                                            elseif ($row['status'] == 'Selesai') echo 'bg-success';
                                            else echo 'bg-secondary'; 
                                        ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($row['foto_bukti'])): ?>
                                        <a href="<?php echo $row['foto_bukti']; ?>" target="_blank" class="btn btn-sm btn-outline-info">Lihat</a>
                                    <?php else: ?>
                                        <span class="text-muted">Tidak Ada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Belum ada laporan yang dikirim.</div>
        <?php endif; ?>

        <a href="dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
