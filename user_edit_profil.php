<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    $update = mysqli_query($conn, "UPDATE users SET nama='$nama', email='$email', no_hp='$no_hp' WHERE id='$user_id'");

    if ($update) {
        echo "<script>alert('Profil berhasil diperbarui');window.location.href='user_dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #c9d6ff, #e2e2e2);
            padding: 40px;
        }
        .container {
            width: 500px;
            margin: auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        label {
            display: block;
            margin: 12px 0 5px;
            font-weight: 500;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: #4e54c8;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #565bd8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Profil</h2>
        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= $data['nama'] ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= $data['email'] ?>" required>

            <label>No HP</label>
            <input type="text" name="no_hp" value="<?= $data['no_hp'] ?>" required>

            <button type="submit" name="update">Simpan Perubahan</button>
        </form>
    </div>
</body>
</html>
