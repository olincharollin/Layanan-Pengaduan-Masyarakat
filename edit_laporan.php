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

// Ambil data laporan berdasarkan ID
$query = $koneksi->prepare("SELECT * FROM laporan_kriminal WHERE id = ? AND pelapor = ?");
$query->bind_param("is", $id, $_SESSION['username']);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo "Laporan tidak ditemukan.";
    exit;
}

$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $lokasi = $_POST['lokasi'];
    $tanggal_kejadian = $_POST['tanggal_kejadian'];
    $status = $_POST['status'];

    $query_update = $koneksi->prepare("UPDATE laporan_kriminal SET judul=?, kategori=?, lokasi=?, tanggal_kejadian=?, status=? WHERE id=? AND pelapor=?");
    $query_update->bind_param("sssssis", $judul, $kategori, $lokasi, $tanggal_kejadian, $status, $id, $_SESSION['username']);

    if ($query_update->execute()) {
        header("Location: lihat_laporan.php");
    } else {
        echo "Gagal memperbarui laporan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="mb-4">Edit Laporan Kriminal</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Laporan</label>
                <input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select class="form-select" name="kategori" required>
                    <option value="Pencurian" <?= $data['kategori'] == 'Pencurian' ? 'selected' : '' ?>>Pencurian</option>
                    <option value="Kekerasan" <?= $data['kategori'] == 'Kekerasan' ? 'selected' : '' ?>>Kekerasan</option>
                    <option value="Penipuan" <?= $data['kategori'] == 'Penipuan' ? 'selected' : '' ?>>Penipuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi Kejadian</label>
                <input type="text" class="form-control" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_kejadian" class="form-label">Tanggal Kejadian</label>
                <input type="date" class="form-control" name="tanggal_kejadian" value="<?= $data['tanggal_kejadian'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" name="status" required>
                    <option value="Diproses" <?= $data['status'] == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="Selesai" <?= $data['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="Menunggu" <?= $data['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="lihat_laporan.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
