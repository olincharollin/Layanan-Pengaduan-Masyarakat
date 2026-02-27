<?php
session_start(); // Wajib di baris paling atas

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "polres_bengkayang");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Cek login dan role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data laporan
$query = mysqli_query($koneksi, "SELECT * FROM laporan_kriminal WHERE id = $id");
$laporan = mysqli_fetch_assoc($query);

if (!$laporan) {
    echo "Laporan tidak ditemukan atau Anda tidak memiliki akses.";
    exit;
}

// Proses ubah status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ubah_status'])) {
    $status_baru = $_POST['status'];
    mysqli_query($koneksi, "UPDATE laporan_kriminal SET status='$status_baru' WHERE id = $id");
    echo "<script>alert('Status berhasil diubah'); window.location='detail_laporan.php?id=$id';</script>";
}

// Proses simpan deskripsi admin
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan_deskripsi'])) {
    $deskripsi_admin = mysqli_real_escape_string($koneksi, $_POST['deskripsi_admin']);
    mysqli_query($koneksi, "UPDATE laporan_kriminal SET deskripsi_admin='$deskripsi_admin' WHERE id = $id");
    echo "<script>alert('Deskripsi berhasil disimpan'); window.location='detail_laporan.php?id=$id';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f1ef;
            font-family: 'Segoe UI', sans-serif;
        }

        .btn-custom {
            background-color: #5b342e;
            border-color: #5b342e;
            color: #fff;
        }

        .btn-custom:hover {
            background-color: #3e241f;
            border-color: #3e241f;
        }

        .card-header {
            background-color: #5b342e;
            color: white;
        }

        .form-select {
            border-color: #ccc;
        }

        .form-control:focus, .form-select:focus {
            border-color: #5b342e;
            box-shadow: 0 0 0 0.2rem rgba(91, 52, 46, 0.25);
        }

        textarea {
            resize: vertical;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <a href="dashboard.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>

        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">Detail Laporan: <?= htmlspecialchars($laporan['judul']) ?></h5>
            </div>
            <div class="card-body">
                <p><strong>Judul:</strong> <?= htmlspecialchars($laporan['judul']) ?></p>
                <p><strong>Isi:</strong> <?= nl2br(htmlspecialchars($laporan['isi'])) ?></p>
                <p><strong>Lokasi:</strong> <?= htmlspecialchars($laporan['lokasi']) ?></p>
                <p><strong>Kategori:</strong> <?= htmlspecialchars($laporan['kategori']) ?></p>
                <p><strong>Status:</strong>
                    <form action="" method="post" class="d-inline">
                        <select name="status" onchange="this.form.submit()" class="form-select w-auto d-inline">
                            <option <?= $laporan['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option <?= $laporan['status'] == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option <?= $laporan['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                        <input type="hidden" name="ubah_status" value="1">
                    </form>
                </p>
                <p><strong>Tanggal Kejadian:</strong> <?= date('d/m/Y', strtotime($laporan['tanggal_kejadian'])) ?></p>
                <p><strong>Tanggal Lapor:</strong> <?= date('d/m/Y H:i', strtotime($laporan['tanggal_lapor'])) ?></p>
                <p><strong>Pelapor:</strong> <?= htmlspecialchars($laporan['pelapor']) ?></p>

                <?php if (!empty($laporan['foto_bukti'])): ?>
                    <div class="mt-3">
                        <strong>Foto Bukti:</strong><br>
                        <a href="<?= htmlspecialchars($laporan['foto_bukti']) ?>" target="_blank">
                            <img src="<?= htmlspecialchars($laporan['foto_bukti']) ?>" class="img-fluid rounded border" style="max-width: 400px;" alt="Bukti Laporan">
                        </a>
                    </div>
                <?php endif; ?>

                <hr>

                <!-- Form Deskripsi Admin -->
                <form method="post" class="mt-4">
                    <div class="mb-3">
                        <label for="deskripsi_admin" class="form-label"><strong>Deskripsi Admin:</strong></label>
                        <textarea name="deskripsi_admin" id="deskripsi_admin" rows="4" class="form-control"><?= htmlspecialchars($laporan['deskripsi_admin']) ?></textarea>
                    </div>
                    <input type="hidden" name="simpan_deskripsi" value="1">
                    <button type="submit" class="btn btn-custom"><i class="bi bi-save"></i> Simpan Deskripsi</button>
                </form>

            </div>
        </div>
    </div>
</body>
</html>
