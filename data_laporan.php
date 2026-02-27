<?php
session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// QUERY AMAN & LANGSUNG JALAN
$query = "SELECT * FROM laporan_kriminal WHERE pelapor = ? ORDER BY tanggal_lapor DESC";
$stmt = $koneksi->prepare($query);

if (!$stmt) {
    die("Query gagal: " . $koneksi->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Laporan Kriminal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .card { border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .status-pending { background-color: #fff3cd; }
        .status-process { background-color: #cce5ff; }
        .status-completed { background-color: #d4edda; }
        .img-thumbnail { max-width: 150px; max-height: 150px; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Data Laporan Kriminal</h2>
            <a href="tambah_laporan.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Laporan
            </a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>
        
        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center 
                                <?= $row['status'] == 'Menunggu' ? 'status-pending' : 
                                   ($row['status'] == 'Diproses' ? 'status-process' : 'status-completed') ?>">
                                <h5 class="mb-0"><?= htmlspecialchars($row['judul']) ?></h5>
                                <span class="badge bg-<?= $row['status'] == 'Menunggu' ? 'warning' : 
                                                      ($row['status'] == 'Diproses' ? 'primary' : 'success') ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <p><strong>Kategori:</strong> <?= htmlspecialchars($row['kategori']) ?></p>
                                <p><strong>Lokasi:</strong> <?= htmlspecialchars($row['lokasi']) ?></p>
                                <p><strong>Tanggal Kejadian:</strong> <?= date('d/m/Y', strtotime($row['tanggal_kejadian'])) ?></p>
                                <p><strong>Tanggal Lapor:</strong> <?= date('d/m/Y H:i', strtotime($row['tanggal_lapor'])) ?></p>
                                
                                <p class="mt-3"><strong>Detail:</strong></p>
                                <p><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                                
                                <?php if (!empty($row['foto_bukti'])): ?>
                                    <div class="mt-3">
                                        <strong>Foto Bukti:</strong><br>
                                        <img src="<?= htmlspecialchars($row['foto_bukti']) ?>" class="img-thumbnail mt-2">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="edit_laporan.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="hapus_laporan.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> Anda belum membuat laporan apapun.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $stmt->close(); ?>