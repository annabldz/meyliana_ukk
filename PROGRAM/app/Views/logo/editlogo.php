<div id="content">

  <div class="pagetitle">
    <h1>Edit Logo</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active">Edit Logo</li>
      </ol>
    </nav>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Edit Logo</h5>
          <form class="row g-3" id="editAlumniForm" action="<?= base_url('/logo/editsave') ?>" method="POST"
            enctype="multipart/form-data">

            <div class="col-12">
              <label for="file" class="form-label">Foto</label>
              <input type="file" class="form-control" id="file" name="file" accept="image/*">
              <small>*Kosongkan jika tidak ingin mengganti foto</small>
            </div>
            <div class="col-12">
              <label for="title" class="form-label">Title</label>
              <input type="text" class="form-control" id="title" name="title" value="<?= esc($love['title']) ?>">
            </div>



            <div class="text-center">

              <input type="hidden" name="niss" value="<?= esc($love['id_setting']) ?>">
              <button type="submit" class="btn btn-primary">Submit</button>
              <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>