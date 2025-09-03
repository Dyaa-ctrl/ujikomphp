<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Kelulusan Tahunan - SMKN 4 Tasikmalaya</title>
  <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
  <style>
    /* Supaya footer selalu di bawah */
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    main {
      flex: 1;
    }
    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
    }
    /* Tombol kembali fixed */
    .btn-kembali {
      position: fixed;
      bottom: 70px; /* agar tidak menutupi footer */
      right: 20px;
      z-index: 1000;
    }
  </style>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">SMKN 4 Tasikmalaya</a>
    </div>
  </nav>

  <main>
    <!-- Judul -->
    <div class="container mt-4">
      <h2 class="fw-bold text-success border-bottom pb-2">Data Kelulusan Tahunan</h2>
      <p class="text-muted">Rekapitulasi kelulusan siswa berdasarkan tahun ajaran.</p>
    </div>

    <!-- Pilih Tahun -->
    <div class="container mb-3">
      <label for="tahun" class="form-label fw-bold">Pilih Tahun Ajaran</label>
      <select id="tahun" class="form-select mb-3" onchange="filterTahun()">
        <option value="all">Semua Tahun</option>
        <option value="2020">2020</option>
        <option value="2021">2021</option>
        <option value="2022">2022</option>
        <option value="2023">2023</option>
        <option value="2024">2024</option>
        <option value="2025">2025</option>
      </select>
    </div>

    <!-- Tabel Rekap -->
    <div class="container mb-5">
      <div class="table-responsive">
        <table class="table table-striped table-hover" id="tabelKelulusan">
          <thead class="table-success">
            <tr>
              <th>Tahun</th>
              <th>Total Peserta</th>
              <th>Lulus</th>
              <th>Tidak Lulus</th>
              <th>Persentase Kelulusan</th>
            </tr>
          </thead>
          <tbody>
            <tr data-tahun="2020">
              <td>2020</td>
              <td>350</td>
              <td>340</td>
              <td>10</td>
              <td>97%</td>
            </tr>
            <tr data-tahun="2021">
              <td>2021</td>
              <td>360</td>
              <td>355</td>
              <td>5</td>
              <td>98.6%</td>
            </tr>
            <tr data-tahun="2022">
              <td>2022</td>
              <td>370</td>
              <td>365</td>
              <td>5</td>
              <td>98.6%</td>
            </tr>
            <tr data-tahun="2023">
              <td>2023</td>
              <td>380</td>
              <td>375</td>
              <td>5</td>
              <td>98.7%</td>
            </tr>
            <tr data-tahun="2024">
              <td>2024</td>
              <td>390</td>
              <td>385</td>
              <td>5</td>
              <td>98.7%</td>
            </tr>
            <tr data-tahun="2025">
              <td>2025</td>
              <td>400</td>
              <td>395</td>
              <td>5</td>
              <td>98.8%</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <!-- Tombol Kembali -->
  <button class="btn btn-outline-success btn-kembali" onclick="history.back()">← Kembali</button>

  <!-- Footer -->
  <footer class="bg-success text-white text-center py-3">
    <p class="mb-0">© 2025 SMKN 4 Tasikmalaya | Data Kelulusan</p>
  </footer>

  <script>
    function filterTahun() {
      let select = document.getElementById("tahun").value;
      let rows = document.querySelectorAll("#tabelKelulusan tbody tr");

      rows.forEach(row => {
        if (select === "all" || row.getAttribute("data-tahun") === select) {
          row.style.display = "";
        } else {
          row.style.display = "none";
        }
      });
    }
  </script>

</body>
</html>
