<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Mahasiswa</h5>
    <form class="row g-3" action="<?= base_url('/siswa/inputsave') ?>" method="POST" enctype="multipart/form-data">

      <div class="col-12">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
      </div>

      <div class="col-12">
        <label for="nis" class="form-label">NIM</label>
        <input type="text" class="form-control" id="nis" name="nis" required>
      </div>

      <div class="col-12">
        <label for="kelas" class="form-label">Kelas</label>
        <input type="text" class="form-control" id="kelas" name="kelas" required>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>
    </form>
  </div>
</div>