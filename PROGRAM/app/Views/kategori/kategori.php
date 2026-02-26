<div class="pagetitle">
  <h1>Tabel Kategori</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item">Table Data</li>
      <li class="breadcrumb-item active">Data Kategori</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <pre></pre>
          <a href="<?= base_url('/kategori/input') ?>" class="btn btn-success mb-3 text-white">Tambah Data Kategori</a>


          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Nama Kategori</th>

                  <th scope="col">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $ms = 1;
                foreach ($love as $key => $value) { ?>
                  <tr>
                    <td><?= $ms++ ?></td>
                    <td><?= $value['nama_kategori'] ?></td>

                    <td>
                      <div class="btn-group" role="group" aria-label="Aksi Kategori">
                        <a href="<?= base_url('kategori/hapus/' . $value['id_kategori']) ?>"
                          class="btn btn-danger btn-delete rounded-pill me-1"
                          onclick="return confirm('Yakin mau hapus kategori ini?')">
                          <i class="bi bi-trash"></i>
                        </a>

                        <a href="<?= base_url('kategori/edit/' . $value['id_kategori']) ?>"
                          class="btn btn-warning rounded-pill me-1">
                          <i class="bi bi-pencil" style="color: white;"></i>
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