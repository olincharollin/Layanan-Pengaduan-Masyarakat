<?php
session_start();

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "polres_bengkayang");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Cek login dan role user
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$queryUser = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'");
$dataUser = mysqli_fetch_assoc($queryUser);

// Hitung jumlah laporan user
$totalLaporan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM laporan_kriminal WHERE user_id='$user_id'"));

// Ambil laporan user
$queryLaporan = mysqli_query($koneksi, "SELECT * FROM laporan_kriminal WHERE user_id='$user_id' ORDER BY tanggal_lapor DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('image/olin.jpg') no-repeat center center fixed;
      background-size: cover;
      position: relative;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: -1;
    }

    .navbar-custom {
      background-color: rgba(27, 28, 33, 0.95);
      box-shadow: 0 0.15rem 1.75rem 0 rgba(255, 255, 255, 0.15);
    }

    .card {
      border: none;
      border-radius: 0.5rem;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.2);
      transition: transform 0.3s;
      background-color: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(5px);
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .bg-custom {
      background-color: #4f2822 !important;
      color: white;
    }

    .text-custom {
      color: #4f2822 !important;
    }

    .badge {
      padding: 0.4em 0.65em;
      border-radius: 0.35rem;
      font-size: 0.85rem;
      font-weight: 500;
    }

    .badge.bg-warning { background-color: #f6c23e; color: #212529; }
    .badge.bg-primary { background-color: #4f2822; }
    .badge.bg-success { background-color: black; }

    .table th {
      background-color: #4f2822;
      color: white;
    }

    .btn-primary {
      background-color: #4f2822;
      border-color: #4f2822;
    }

    .btn-primary:hover {
      background-color: #3b1e1a;
      border-color: #3b1e1a;
    }

    footer {
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(3px);
    }

    .table-hover tbody tr:hover {
      background-color: rgba(255, 255, 255, 0.7);
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .badge i {
      margin-right: 4px;
    }

    .text-success {
      font-weight: 500;
    }

    .fst-italic {
      font-style: italic;
      color: #999;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .table tbody tr {
      animation: fadeInUp 0.5s ease both;
    }

    .btn-action {
      padding: 0.3rem 0.6rem;
      font-size: 0.85rem;
      border-radius: 0.35rem;
      transition: all 0.2s ease;
    }

    .btn-action:hover {
      opacity: 0.85;
    }

    .btn-detail {
      background-color: #17a2b8;
      color: white;
    }

    .btn-hapus {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>
<body class="min-vh-100 d-flex flex-column">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="bi bi-shield-lock"></i>KEPOLISIAN</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="user_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($dataUser['nama']) ?>&background=fff&color=4e73df" width="32" class="rounded-circle me-2">
            <?= htmlspecialchars($dataUser['nama']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container flex-grow-1">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-white">Dashboard Anda</h1>
    <a href="user_tambah_laporan.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Laporan</a>
  </div>

  <div class="row mb-4">
    <div class="col-md-6 mb-3">
      <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted text-uppercase mb-1">Total Laporan Anda</h6>
            <h2 class="mb-0"><?= $totalLaporan ?></h2>
          </div>
          <div class="icon bg-custom text-white rounded-circle p-3">
            <i class="bi bi-file-earmark-text" style="font-size: 1.5rem;"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel Laporan -->
  <div class="card mb-5">
    <div class="card-header bg-custom text-white">
      <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i> Laporan Anda</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Isi</th>
              <th>Status</th>
              <th>Tanggapan</th>
              <th>Tanggal</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($queryLaporan) > 0): ?>
              <?php $no = 1; while ($laporan = mysqli_fetch_assoc($queryLaporan)) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($laporan['judul']) ?></td>
                  <td><?= htmlspecialchars($laporan['isi']) ?></td>
                  <td>
                    <span class="badge bg-<?= 
                      $laporan['status'] == 'Menunggu' ? 'warning' : 
                      ($laporan['status'] == 'Diproses' ? 'primary' : 'success') ?>">
                      <i class="bi <?= 
                        $laporan['status'] == 'Menunggu' ? 'bi-hourglass-split' : 
                        ($laporan['status'] == 'Diproses' ? 'bi-gear' : 'bi-check-circle') ?>"></i>
                      <?= $laporan['status'] ?>
                    </span>
                  </td>
                  <td>
                    <?php if (!empty($laporan['deskripsi_admin'])): ?>
                      <span class="text-success"><?= nl2br(htmlspecialchars($laporan['deskripsi_admin'])) ?></span>
                    <?php else: ?>
                      <span class="fst-italic">Belum ada tanggapan</span>
                    <?php endif; ?>
                  </td>
                  <td><?= date('d/m/Y H:i', strtotime($laporan['tanggal_lapor'])) ?></td>
                  <td>
                    <a href="user_detail_laporan.php?id=<?= $laporan['id'] ?>" class="btn btn-action btn-detail" title="Lihat Detail"><i class="bi bi-eye"></i></a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center py-4">Belum ada laporan yang dikirim.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="py-3 mt-auto text-white bg-custom">
  <div class="container text-center">
   <span>Sistem Laporan Kriminal &copy; 2025</span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
