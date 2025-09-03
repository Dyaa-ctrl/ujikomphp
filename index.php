<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
  <title>Website resmi SMKN 4 Tasikmalaya</title>
</head>
<body class="bg-light">
  
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="index.html">
        <img src="./img/logo.png" alt="Logo" width="45" height="50" class="me-2" />
        <span class="fw-bold">SMKN 4 Tasikmalaya</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav" aria-controls="navbarNav"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
            <?php include 'menu.php'; ?>
          </ul>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->

  <div class="container my-5">

    <!-- Berita -->
    <section id="berita">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-success d-inline-block" style="border-bottom: 2px solid #198754;">Berita</h2>
      </div>
      <?php
$data = [
  [
    'icon' => 'https://img.icons8.com/plasticine/100/graduation-scroll.png',
    'title' => 'Kelulusan',
    'periode' => '2020-2025',
    'link' => 'datkel2020-2025.php',
    'button' => 'Lihat Data Kelulusan'
  ],
  [
    'icon' => 'https://img.icons8.com/ios/50/student-center.png',
    'title' => 'Penerimaan',
    'periode' => '2020-2025',
    'link' => 'penerimaan.php',
    'button' => 'Lihat Data Penerimaan'
  ],
  [
    'icon' => 'https://img.icons8.com/ios/100/student-female.png',
    'title' => 'Kelulusan',
    'periode' => '2015-2019',
    'link' => 'datkel2015-2019.php',
    'button' => 'Lihat Data Kelulusan'
  ]
];
?>

<div class="row g-4">
  <?php foreach ($data as $item): ?>
    <div class="col-md-4">
      <div class="card shadow-sm h-100 text-center">
        <img src="<?php echo $item['icon']; ?>" class="mt-3 mx-auto" width="100" />
        <div class="card-body">
          <h5 class="card-title fw-bold"><?php echo $item['title']; ?></h5>
          <p class="card-text text-muted"><?php echo $item['periode']; ?></p>
          <a href="<?php echo $item['link']; ?>" class="btn btn-success btn-sm"><?php echo $item['button']; ?></a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

    </section>
    <!-- End Berita -->

    <!-- Galeri -->
    <section id="galeri" class="mt-5">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-success d-inline-block" style="border-bottom: 2px solid #198754;">Galeri</h2>
      </div>
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/gunung.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/lava.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/gunung.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/lava.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="galeri.php" class="btn btn-outline-success">Lihat Lebih Banyak</a>
      </div>
    </section>
    <!-- End Galeri -->

    <!-- Statistik -->
    <section id="statistik" class="mt-5">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-success d-inline-block" style="border-bottom: 2px solid #198754;">Data Statistik</h2>
      </div>
      <div class="row g-3 text-center">
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">1500</h2>
            <p class="mb-0">Siswa</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">100</h2>
            <p class="mb-0">Guru</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">45</h2>
            <p class="mb-0">Rombel</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">5</h2>
            <p class="mb-0">Program Keahlian</p>
          </div>
        </div>
      </div>
    </section>
    <!-- End Statistik -->

  </div>

  <!-- Footer -->
  <?php include 'footer.php'; ?>
  <!-- End Footer -->

  <script src="./vendor/bs/bs.bundle.min.js"></script>
</body>
</html>
