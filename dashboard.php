<?php
session_start();

$koneksi = mysqli_connect("localhost", "root", "", "polres_bengkayang");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$username = $_SESSION['username'];
$user_query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
$user = mysqli_fetch_assoc($user_query);

$total_laporan = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT COUNT(*) as total FROM laporan_kriminal"))['total'];
$laporan_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT COUNT(*) as total FROM laporan_kriminal WHERE status = 'Menunggu'"))['total'];
$laporan_diproses = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT COUNT(*) as total FROM laporan_kriminal WHERE status = 'Diproses'"))['total'];
$laporan_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT COUNT(*) as total FROM laporan_kriminal WHERE status = 'Selesai'"))['total'];

$recent_laporan = mysqli_query($koneksi, 
    "SELECT * FROM laporan_kriminal ORDER BY tanggal_lapor DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - Sistem Laporan Kriminal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      min-height: 100vh;
      background: url('image/olin.jpg') no-repeat center center fixed;
      background-size: cover;
      position: relative;
      color: #fff;
    }
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.5); /* Lapisan gelap transparan */
      z-index: -1;
    }
    .navbar-custom {
      background-color: rgba(27, 28, 33, 0.95);
      box-shadow: 0 0.15rem 1.75rem 0 rgba(255, 255, 255, 0.15);
    }
    .card {
      border: none;
      border-radius: 0.5rem;
      background-color: rgba(255, 255, 255, 0.9);
      box-shadow: 0 0.25rem 1rem rgba(0,0,0,0.3);
      backdrop-filter: blur(6px);
      transition: transform 0.3s ease;
      color: #212529;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .stat-card {
      border-left: 0.25rem solid;
    }
    .stat-card.primary { border-left-color: #5b342e; }
    .stat-card.success { border-left-color: #1cc88a; }
    .stat-card.warning { border-left-color: #f6c23e; }
    .stat-card.info { border-left-color: #36b9cc; }
    .badge {
      padding: 0.45em 0.7em;
      font-size: 0.85rem;
      font-weight: 600;
      border-radius: 0.35rem;
    }
    .badge.bg-warning { background-color: #f6c23e; color: #212529; }
    .badge.bg-custom { background-color: #5b342e; color: #fff; }
    .badge.bg-success { background-color: #1cc88a; color: #fff; }
    .btn-custom {
      background-color: #5b342e;
      border-color: #5b342e;
      color: white;
    }
    .btn-custom:hover {
      background-color: #472820;
      border-color: #472820;
    }
    .bg-custom {
      background-color: #5b342e !important;
      color: #fff;
    }
    .table-responsive {
      border-radius: 0.5rem;
      overflow: hidden;
    }
    .table th {
      background-color: #5b342e;
      color: white;
    }
    footer {
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(4px);
      border-top: 1px solid #ccc;
      padding: 1rem 0;
      font-size: 14px;
      color: #333;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="bi bi-shield-lock"></i>KEPOLISIAN</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" href="detail_laporan.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
          </li>
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
              <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama']) ?>&background=fff&color=5b342e" class="me-2" width="32" style="border-radius: 50%;"/>
              <?= htmlspecialchars($user['nama']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><hr class="dropdown-divider" /></li>
              <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0 text-white">Dashboard</h1>
    </div>

    <div class="row mb-4">
      <div class="col-md-3 mb-3">
        <div class="card stat-card primary h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <h6 class="text-muted mb-0">Total Laporan</h6>
                <h2 class="mb-0"><?= $total_laporan ?></h2>
              </div>
              <div class="icon-circle bg-custom text-white">
                <i class="bi bi-file-earmark-text fs-4"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="card stat-card warning h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <h6 class="text-muted mb-0">Menunggu</h6>
                <h2 class="mb-0"><?= $laporan_menunggu ?></h2>
              </div>
              <div class="icon-circle bg-warning text-white">
                <i class="bi bi-clock-history fs-4"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="card stat-card info h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <h6 class="text-muted mb-0">Diproses</h6>
                <h2 class="mb-0"><?= $laporan_diproses ?></h2>
              </div>
              <div class="icon-circle bg-info text-white">
                <i class="bi bi-gear-wide-connected fs-4"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="card stat-card success h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <h6 class="text-muted mb-0">Selesai</h6>
                <h2 class="mb-0"><?= $laporan_selesai ?></h2>
              </div>
              <div class="icon-circle bg-success text-white">
                <i class="bi bi-check-circle fs-4"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header bg-custom text-white">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i> Laporan Terbaru</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal Lapor</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if(mysqli_num_rows($recent_laporan) > 0): ?>
                <?php $no = 1; while($laporan = mysqli_fetch_assoc($recent_laporan)): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($laporan['judul']) ?></td>
                    <td><?= htmlspecialchars($laporan['kategori']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($laporan['tanggal_lapor'])) ?></td>
                    <td>
                      <span class="badge bg-<?= 
                        $laporan['status'] == 'Menunggu' ? 'warning' : 
                        ($laporan['status'] == 'Diproses' ? 'custom' : 'success') ?>">
                        <?= $laporan['status'] ?>
                      </span>
                    </td>
                    <td>
                      <a href="detail_laporan.php?id=<?= $laporan['id'] ?>" class="btn btn-sm btn-custom">
                        <i class="bi bi-eye"></i> Detail
                      </a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-center py-4">Tidak ada laporan terbaru</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <footer class="text-center mt-5 py-3">
   <span>Sistem Laporan Kriminal &copy; 2025</span>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
