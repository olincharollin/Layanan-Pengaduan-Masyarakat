<?php
session_start();

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "polres_bengkayang");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama'] ?? '');
    $username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? '');
    $email = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($nama && $username && $email && $password) {
        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah dipakai!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (nama, username, email, password, no_hp, role) 
                      VALUES ('$nama', '$username', '$email', '$password_hash', '$no_hp', '$role')";
            $insert = mysqli_query($koneksi, $query);

            if ($insert) {
                $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Gagal menyimpan ke database: " . mysqli_error($koneksi);
            }
        }
    } else {
        $error = "Semua field wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register | Polres Bengkayang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      background: url('image/olin.jpg') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
      overflow: hidden;
    }

    .overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      z-index: 0;
    }

    .form-container {
      position: relative;
      z-index: 1;
      max-width: 500px;
      width: 100%;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(12px);
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.2);
      color: white;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: bold;
      color: #fff;
    }

    label {
      font-weight: 500;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.9);
      border: none;
      border-radius: 8px;
      padding: 10px 15px;
      font-size: 14px;
    }

    .btn-primary {
      background-color: #4f2822;
      border: none;
      border-radius: 8px;
      padding: 10px;
      font-weight: bold;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #3b1e1a;
    }

    .alert {
      font-size: 14px;
    }

    a {
      color: #fff;
      text-decoration: underline;
    }

    a:hover {
      color: #d1d1d1;
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <div class="form-container">
    <h2>Registrasi Akun</h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="no_hp" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <input type="hidden" name="role" value="user">
      <button type="submit" name="register" class="btn btn-primary w-100">Daftar</button>
    </form>

    <p class="mt-3 text-center">
      Sudah punya akun? <a href="login.php">Login di sini</a>
    </p>
  </div>
</body>
</html>
