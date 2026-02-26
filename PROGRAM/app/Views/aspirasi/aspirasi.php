<div class="pagetitle">
  <h1>Tabel Pengaduan</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Table Data</li>
      <li class="breadcrumb-item active">Data Pengaduan</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <pre></pre>
     <div class="mb-4">
  <form action="<?= base_url('aspirasi') ?>" method="get" class="row g-2 align-items-end">
    
    <div class="col-md-2">
      <label class="form-label">Tanggal</label>
      <input type="date" name="tgl" value="<?= $_GET['tgl'] ?? '' ?>" class="form-control">
    </div>

    <div class="col-md-2">
      <label class="form-label">Bulan</label>
      <input type="month" name="bulan" value="<?= $_GET['bulan'] ?? '' ?>" class="form-control">
    </div>

    <div class="col-md-2">
      <label class="form-label">NIM</label>
      <input type="text" name="nis" value="<?= $_GET['nis'] ?? '' ?>" class="form-control" placeholder="Cari NIM">
    </div>

    <div class="col-md-2">
      <label class="form-label">Kategori</label>
      <select name="kategori" class="form-select">
        <option value="">-- Semua Kategori --</option>
        <?php foreach ($kategori as $k) : ?>
          <option value="<?= $k['id_kategori'] ?>" <?= (isset($_GET['kategori']) && $_GET['kategori'] == $k['id_kategori']) ? 'selected' : '' ?>>
            <?= $k['nama_kategori'] ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-funnel"></i> Filter
      </button>
    </div>

    <div class="col-md-2">
      <a href="<?= base_url('aspirasi') ?>" class="btn btn-secondary w-100">
        <i class="bi bi-x-circle"></i> Reset
      </a>
    </div>

  </form>
</div>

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
                foreach ($love as $key => $value) { ?>
                  <tr>
                    <td><?= $ms++ ?></td>
                    <td><?= $value->nis ?></td>
                    <td><?= $value->nama_kategori ?></td>
                    <td><?= $value->lokasi ?></td>
                    <td><?= $value->keterangan ?></td>

                    <td>
                      <div class="btn-group" role="group" aria-label="Aksi Pengaduan">
                        
                        <a href="<?= base_url('aspirasi/detail/' . $value->id_pelaporan) ?>" class="btn btn-info rounded-pill me-1">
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