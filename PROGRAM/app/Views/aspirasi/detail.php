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

    <div class="pagetitle">
      <h1>Detail Pengaduan</h1>
      <a href="<?= base_url('aspirasi') ?>" class="btn btn-secondary btn-sm mt-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>

    </div>

    <section class="section">
      <div class="row">

        <div class="col-lg-5">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Informasi Pengaduan</h5>

              <table class="table table-borderless">
                <tr>
                  <th width="40%" class="text-start">NIM</th>
                  <td class="text-start"><?= $aspirasi->nis ?></td>
                </tr>
                <tr>
                  <th class="text-start">Kategori</th>
                  <td class="text-start"><?= $aspirasi->nama_kategori ?></td>
                </tr>
                <tr>
                  <th class="text-start">Lokasi</th>
                  <td class="text-start"><?= $aspirasi->lokasi ?></td>
                </tr>
                <tr>
                  <th class="text-start">Keterangan</th>
                  <td class="text-start"><?= $aspirasi->keterangan ?></td>
                </tr>
                <tr>
                  <th class="text-start">Status</th>
                  <td class="text-start">
                    <?php
                    $badge = 'secondary';
                    if ($aspirasi->status == 'Menunggu')
                      $badge = 'warning';
                    elseif ($aspirasi->status == 'Proses')
                      $badge = 'info';
                    elseif ($aspirasi->status == 'Selesai')
                      $badge = 'success';
                    ?>
                    <span class="badge bg-<?= $badge ?>"><?= $aspirasi->status ?></span>
                  </td>
                </tr>
              </table>

            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">History Perubahan Status</h5>
              <div class="d-flex justify-content-end mb-3">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUpdateStatus">
                  <i class="bi bi-pencil-square"></i> Update Status
                </button>
              </div>

              <?php if (empty($history)) { ?>
                <div class="alert alert-light text-center">
                  Belum ada riwayat perubahan
                </div>
              <?php } ?>

              <div class="activity">

                <?php foreach ($history as $h) {
                  $badge = 'secondary';
                  if ($h->status == 'Menunggu')
                    $badge = 'warning';
                  elseif ($h->status == 'Proses')
                    $badge = 'info';
                  elseif ($h->status == 'Selesai')
                    $badge = 'success';
                  ?>
                  <div class="activity-item d-flex">
                    <div class="activite-label">
                      <?= date('d M Y', strtotime($h->created_at)) ?>
                      <br>
                      <small class="text-muted" style="padding-left: 10px; display: inline-block;">
                        <?= date('H:i', strtotime($h->created_at)) ?>
                      </small>
                    </div>

                    <i class="bi bi-circle-fill activity-badge text-<?= $badge ?>" style="margin-left: 10px;"></i>
                    <div class="activity-content" style="text-align: left;"> 

                      <div class="fw-bold mb-1" style="padding-left: 10px; display: inline-block;">
                        <?= $h->nama ?? $h->created_by ?>
                      </div>

                      <div class="mb-2">
                        <?php
                        $prevStatus = null;
                        $index = array_search($h, $history);

                        if ($index !== false && $index > 0) {
                          $prevStatus = $history[$index - 1]->status;
                        }

                        $isChanged = ($prevStatus !== null && $prevStatus != $h->status);
                        ?>

                        <?php if ($isChanged) { ?>
                          Mengubah status menjadi
                        <?php } else { ?>
                          Status masih
                        <?php } ?>

                        <span class="badge bg-<?= $badge ?>">
                          <?= $h->status ?>
                        </span>
                      </div>

                      <?php if (!empty($h->feedback)) { ?>
                        <div class="alert alert-light border">
                          <i class="bi bi-chat-left-text"></i>
                          <?= $h->feedback ?>
                        </div>
                      <?php } ?>

                    </div>
                  </div>

                <?php } ?>

              </div>

            </div>
          </div>
        </div>

      </div>
    </section>

  </main>

  <div class="modal fade" id="modalUpdateStatus" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <form action="<?= base_url('aspirasi/update_status') ?>" method="post">

          <div class="modal-header">
            <h5 class="modal-title">
              <i class="bi bi-arrow-repeat"></i>
              Update Status & Feedback
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">

            <input type="hidden" name="id_pelaporan" value="<?= $aspirasi->id_pelaporan ?>">

            <div class="mb-3">
              <label class="form-label fw-bold">
                Ubah Status (Opsional)
              </label>

              <select name="status" class="form-select">
                <option value="">-- Tidak mengubah status --</option>
                <option value="Menunggu">Menunggu</option>
                <option value="Proses">Proses</option>
                <option value="Selesai">Selesai</option>
              </select>

              <small class="text-muted">
                Kosongkan jika hanya ingin memberi feedback.
              </small>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">
                Feedback
              </label>

              <textarea name="feedback" class="form-control" rows="4" placeholder="Tulis feedback untuk Mahasiswa..."
                required></textarea>
            </div>

          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              Batal
            </button>
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save"></i> Simpan
            </button>
          </div>

        </form>

      </div>
    </div>
  </div>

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