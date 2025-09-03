<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
    <title>Galeri SMKN 4 Tasikmalaya</title>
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
          <?php
          include 'menu.php'; 
          ?>
        </ul>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->
    <!-- Galeri SMKN 4 Tasikmalaya -->
    <div class="container my-5 text-center">
      <h2
        class="fw-bold text-success d-inline-block mb-4"
        style="border-bottom: 2px solid #198754"
      >
        Galeri
      </h2>

      <?php
// Array berisi nama file gambar
$gambar = [
  'smkn4.png',
  'smkn4.png',
  'smkn4.png',
  'smkn4.png',
  'smkntaunsod.png',
  'smkntaunsod.png',
  'smkntaunsod.png',
  'smkntaunsod.png',
  'smkn4.png',
  'smkn4.png',
  'smkntaunsod.png',
  'smkntaunsod.png',
];
?>

<div class="row">
  <?php foreach ($gambar as $index => $img): ?>
    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
      <img 
        src="img/<?php echo $img; ?>" 
        class="img-fluid rounded shadow-sm" 
        alt="Galeri <?php echo $index + 1; ?>" 
        loading="lazy"
      />
    </div>
  <?php endforeach; ?>
</div>
    </div>
    <?php include 'footer.php'; ?>
  </body>
</html>
