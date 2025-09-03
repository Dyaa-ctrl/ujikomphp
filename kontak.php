<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
    <title>Kontak</title>
</head>
<body>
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

      <div class="text-center mt-5 mb-5">
        <h1>Kontak SMK Negeri 4 Tasikmalaya</h1>
      </div>

    <!-- Kontak -->
    <div class="container mt-4">
      <div class="row g-4">
        <div class="col-md-6">
          <div
            class="card border-0 shadow-sm rounded-3 p-3 d-flex flex-row align-items-center">
            <div
              class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3">
              <img
                width="32"
                height="32"
                src="https://img.icons8.com/color/48/apple-phone.png"
                alt="phone"
              />
            </div>
            <div>
              <h6 class="mb-1 fw-bold">(0265) 334889</h6>
              <p class="mb-0 text-muted">Telepon</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div
            class="card border-0 shadow-sm rounded-3 p-3 d-flex flex-row align-items-center"
          >
            <div
              class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3"
            >
              <img
                width="50"
                height="50"
                src="https://img.icons8.com/clouds/50/new-post.png"
                alt="new-post"
              />
            </div>
            <div>
              <h6 class="mb-1 fw-bold">info@smkn4-tsm.sch.id</h6>
              <p class="mb-0 text-muted">Email</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 mx-auto">
          <div
            class="card border-0 shadow-sm rounded-3 p-3 d-flex flex-row align-items-center"
          >
            <div
              class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3"
            >
              <img
                width="45"
                height="45"
                src="https://img.icons8.com/ios/50/marker--v1.png"
                alt="marker--v1"
              />
            </div>
            <div>
              <h6 class="mb-1 fw-bold">
                Jl. Depok, Sukamenak, Kec. Purbaratu, Kab. Tasikmalaya<br />Jawa
                Barat 46196
              </h6>
              <p class="mb-0 text-muted">Alamat</p>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Footer -->
  <?php include 'footer.php'; ?>
  <!-- End Footer -->
</body>
</html>