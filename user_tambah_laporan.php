<?php
session_start();
include 'config.php'; // pastikan $koneksi disini valid

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['kirim'])) {
    $user_id = $_SESSION['user_id'];
    $judul = $_POST['judul'];
    $isi = $_POST['deskripsi'];
    $lokasi = $_POST['lokasi'];
    $kategori = $_POST['kategori'];
    $tanggal_kejadian = $_POST['tanggal_kejadian'];
    $pelapor = $_SESSION['username']; // asumsi username disimpan di session

    $status = 'Menunggu';
    $tanggal_lapor = date('Y-m-d H:i:s');

    // Upload file
    $foto_bukti = '';
    if ($_FILES['foto_bukti']['name'] != '') {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true); // buat folder kalau belum ada
        }

        $ext = pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION);
        $nama_file = 'bukti_' . time() . '.' . $ext;
        $target_file = $target_dir . $nama_file;

        if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $target_file)) {
            $foto_bukti = $target_file;
        } else {
            echo "<script>alert('Upload foto gagal!');</script>";
            $foto_bukti = NULL;
        }
    }

    $insert = mysqli_query($koneksi, "INSERT INTO laporan_kriminal 
        (user_id, judul, isi, lokasi, kategori, tanggal_kejadian, foto_bukti, status, tanggal_lapor, pelapor)
        VALUES
        ('$user_id', '$judul', '$isi', '$lokasi', '$kategori', '$tanggal_kejadian', '$foto_bukti', '$status', '$tanggal_lapor', '$pelapor')");

    if ($insert) {
        echo "<script>alert('Laporan berhasil dikirim');window.location.href='user_dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim laporan: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Laporan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f1ef;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 650px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 25px;
            color: #5b342e;
            text-align: center;
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            color: #333;
        }

        input[type="text"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        button[type="submit"] {
            background-color: #5b342e;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            margin-top: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        button[type="submit"]:hover {
            background-color: #3d211c;
        }

        select:focus,
        input:focus,
        textarea:focus {
            border-color: #5b342e;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(91, 52, 46, 0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Tambah Laporan Kriminal</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Judul</label>
            <input type="text" name="judul" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="5" required></textarea>

            <label>Lokasi Kejadian</label>
            <input type="text" name="lokasi" required>

            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Pencurian">Pencurian</option>
                <option value="Kekerasan">Kekerasan</option>
                <option value="Penipuan">Penipuan</option>
                 <option value="Pelanggaran">Pelanggaran</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <label>Tanggal Kejadian</label>
            <input type="date" name="tanggal_kejadian" required>

            <label>Upload Bukti (Foto)</label>
            <input type="file" name="foto_bukti" accept="image/*">

            <button type="submit" name="kirim">Kirim Laporan</button>
        </form>
    </div>
</body>
</html>
