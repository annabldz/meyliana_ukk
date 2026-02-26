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

    .table td,
    .table th {
      vertical-align: middle;
      text-align: left;
      padding: 0.75rem;
      word-wrap: break-word;
    }

    .table th {
      text-align: left;
    }
  </style>
</head>

<body>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Data Pengaduan By Mahasiswa <?= !empty($nama) ? $nama : '(-)' ?></h1>
      <a href="<?= base_url('pengaduan') ?>" class="btn btn-secondary btn-sm mt-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <pre></pre>
              <a href="<?= base_url('/aspirasi/input/' . $nis) ?>" class="btn btn-success mb-3 text-white">Tambah
                Pengaduan</a>

              <div class="table-responsive">
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th scope="col">No</th>
                      <th scope="col">NIM</th>
                      <th scope="col">Kategori</th>
                      <th scope="col">Lokasi</th>
                      <th scope="col">Keterangan</th>

                      <th scope="col">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $ms = 1;
                    foreach ($pengaduan as $key => $value) { ?>
                      <tr>
                        <td><?= $ms++ ?></td>
                        <td><?= $value->nis ?></td>
                        <td><?= $value->nama_kategori ?></td>
                        <td><?= $value->lokasi ?></td>
                        <td><?= $value->keterangan ?></td>

                        <td>
                          <div class="btn-group" role="group" aria-label="Aksi Siswa">
                            <a href="<?= base_url('aspirasi/hapus/' . $value->id_pelaporan) ?>"
                              class="btn btn-danger btn-delete rounded-pill me-1"
                              onclick="return confirm('Yakin mau hapus pengaduan ini?')">
                              <i class="bi bi-trash"></i>
                            </a>

                            <a href="<?= base_url('aspirasi/edit/' . $value->id_pelaporan) ?>"
                              class="btn btn-warning rounded-pill me-1">
                              <i class="bi bi-pencil" style="color: white;"></i>
                            </a>
                            <a href="<?= base_url('datapengaduan/detail/' . $value->id_pelaporan) ?>"
                              class="btn btn-info rounded-pill me-1">
                              <i class="bi bi-info" style="color: white;"></i>
                            </a>

                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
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