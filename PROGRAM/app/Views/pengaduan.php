<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Pengaduan UIB</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link href="<?= base_url('assets/img/Logo-UIB.png') ?>" rel="icon">
  <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">

  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    #main {
      margin-left: 0 !important;
      padding-left: 20px !important;
    }

    .pagetitle {
      text-align: center;
    }

    .logo2 {
      justify-content: center;
      margin-bottom: 20px;
      display: flex;
    }

    .card-body {
      text-align: center;
    }
  </style>
</head>

<body>

  <main id="main" class="main">

    <div class="pagetitle">
      <a href="#" class="logo2 d-flex align-items-center">
        <img src="assets/img/logo.png" class="logo-img" alt="Logo">
      </a>
      <h1>Halaman Pengaduan Sarana dan Prasarana Universitas Internasional Batam (UIB)</h1>
      <a href="<?= base_url('login') ?>" class="btn btn-secondary btn-sm mt-2">
        <i class="bi bi-arrow-left"></i> Login sebagai Admin
      </a>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-6 mx-auto">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambahkan Pengaduan</h5>
              <p>Masukkan NIM terlebih dahulu untuk membuat pengaduan.</p>
              <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger text-center">
                  <?= session()->getFlashdata('error') ?>
                </div>
              <?php endif; ?>
              <form class="row g-3 " action="<?= base_url('/aspirasi/cekNim') ?>" method="POST"
                enctype="multipart/form-data">

                <div class="col-12">
                  <input type="text" class="form-control" id="nis" name="nis" required>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Cek NIM</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form>
            </div>
          </div>

        </div>


      </div>
    </section>

  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <script src="assets/js/main.js"></script>

</body>

</html>