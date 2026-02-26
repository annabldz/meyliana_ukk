<div id="content">

  <div class="pagetitle">
    <h1>Edit Mahasiswa</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active">Edit Mahasiswa</li>
      </ol>
    </nav>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Mahasiswa</h5>
          <form class="row g-3" id="editAlumniForm" action="<?= base_url('/siswa/editsave') ?>" method="POST"
            enctype="multipart/form-data">

            <div class="col-12">
              <label for="nama" class="form-label">Nama</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?= esc($love['nama']) ?>">
            </div>

            <div class="col-12">
              <label for="nis" class="form-label">NIS</label>
              <input type="text" class="form-control" id="nis" name="nis" value="<?= esc($love['nis']) ?>">
            </div>

            <div class="col-12">
              <label for="kelas" class="form-label">Kelas</label>
              <input type="text" class="form-control" id="kelas" name="kelas" required
                value="<?= esc($love['kelas']) ?>">
            </div>

            <div class="text-center">

              <input type="hidden" name="niss" value="<?= esc($love['nis']) ?>">
              <button type="submit" class="btn btn-primary">Submit</button>
              <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>