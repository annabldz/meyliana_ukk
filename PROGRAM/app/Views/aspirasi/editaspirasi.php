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

  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.snow.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.bubble.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/remixicon/remixicon.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/simple-datatables/style.css') ?>" rel="stylesheet">

  <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">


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
    <section class="section">
      <div class="row justify-content-center">
        <div class="col-lg-6">

          <div class="pagetitle">
            <h1>Edit Pengaduan</h1>

          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <pre></pre>
                  <form class="row g-3" id="editAlumniForm" action="<?= base_url('/aspirasi/editsave') ?>" method="POST"
                    enctype="multipart/form-data">

                    <input type="hidden" name="nis" value="<?= esc($love['nis']) ?>">
                    <div class="col-12">
                      <label for="kategori" class="form-label">Kategori</label>
                      <select name="kategori" id="kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $r): ?>
                          <option value="<?= $r['id_kategori'] ?>" <?= ($love['id_kategori'] == $r['id_kategori']) ? 'selected' : '' ?>>
                            <?= esc($r['nama_kategori']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="col-12">
                      <label for="lokasi" class="form-label">Lokasi</label>
                      <input type="text" class="form-control" id="lokasi" name="lokasi" required
                        value="<?= esc($love['lokasi']) ?>">
                    </div>

                    <div class="col-12">
                      <label for="keterangan" class="form-label">Keterangan</label>
                      <input type="text" class="form-control" id="keterangan" name="keterangan" required
                        value="<?= esc($love['keterangan']) ?>">
                    </div>


                    <div class="text-center">

                      <input type="hidden" name="niss" value="<?= esc($love['id_pelaporan']) ?>">
                      <button type="submit" class="btn btn-primary">Submit</button>
                      <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
    </section>


  </main>


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <script src="<?= base_url('assets/vendor/apexcharts/apexcharts.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/chart.js/chart.umd.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/echarts/echarts.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/quill/quill.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/simple-datatables/simple-datatables.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/tinymce/tinymce.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/php-email-form/validate.js') ?>"></script>

  <script src="<?= base_url('assets/js/main.js') ?>"></script>

</body>

</html>