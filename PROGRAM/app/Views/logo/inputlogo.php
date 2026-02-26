<div class="card">
  <div class="card-body">
    <h5 class="card-title">Input Logo</h5>
    <form class="row g-3" action="<?= base_url('/logo/inputsave') ?>" method="POST" enctype="multipart/form-data">

      <div class="col-12">
        <label for="file" class="form-label">Logo</label>
        <input type="file" class="form-control" id="file" name="file" accept="image/*" required>
      </div>

      <div class="col-12">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
      </div>


      <div class="text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>
    </form>
  </div>
</div>