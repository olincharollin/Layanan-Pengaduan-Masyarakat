<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Polres Bengkayang | Sistem Laporan Kriminal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background-color: #0d6efd;
    }
    .navbar-brand {
      color: #fff !important;
      font-weight: bold;
    }
    .nav-link {
      color: #fff !important;
    }
    .hero {
      padding: 100px 20px;
      background: url('images/polres.jpg') no-repeat center center/cover;
      color: white;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
      text-align: center;
    }
    .btn-custom {
      padding: 12px 30px;
      font-size: 18px;
      border-radius: 10px;
    }
    .features {
      background: white;
      padding: 60px 20px;
    }
    .feature-card {
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 10px;
      padding: 30px;
      transition: 0.3s;
    }
    .feature-card:hover {
      transform: translateY(-5px);
    }
    .footer {
      background-color: #0d6efd;
      color: white;
      text-align: center;
      padding: 20px 10px;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">Polres Bengkayang</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<div class="hero">
  <h1 class="animate__animated animate__fadeInDown">Sistem Pelayanan Laporan Kriminal</h1>
  <p class="lead animate__animated animate__fadeInUp">Polres Bengkayang – Cepat, Aman, dan Terpercaya</p>
</div>

<!-- Tentang -->
<section id="tentang" class="features text-center">
  <div class="container">
    <h2 class="mb-4">Tentang Sistem</h2>
    <p>Sistem ini memudahkan masyarakat untuk melaporkan tindakan kriminal secara online dan membantu petugas dalam menangani laporan dengan cepat dan efisien.</p>
  </div>
</section>

<!-- Fitur -->
<section id="fitur" class="features">
  <div class="container">
    <div class="row text-center">
      <h2 class="mb-5">Fitur Unggulan</h2>

      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <h5>Laporan Online</h5>
          <p>Laporkan kejadian tanpa harus ke kantor polisi secara langsung.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <h5>Notifikasi Proses</h5>
          <p>Dapatkan informasi perkembangan laporanmu secara berkala.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <h5>Verifikasi Cepat</h5>
          <p>Data laporan akan diverifikasi oleh petugas yang berwenang secara efisien.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Kontak -->
<section id="kontak" class="features bg-light">
  <div class="container text-center">
    <h2 class="mb-4">Kontak Cepat</h2>
    <p>Hubungi kami jika Anda membutuhkan bantuan:</p>
    <p><strong>Telp:</strong> (0562) 123456 | <strong>Email:</strong> polresbky@gmail.com</p>
    <p><strong>Alamat:</strong> Jl. Merdeka No.99, Bengkayang, Kalimantan Barat</p>
  </div>
</section>
    
<!-- Footer -->
<footer class="footer">
  &copy; <?= date('Y'); ?> Polres Bengkayang. Sistem Laporan Kriminal.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
