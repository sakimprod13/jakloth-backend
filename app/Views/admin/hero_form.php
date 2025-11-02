<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= esc($title) ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Form Hero Banner</h3>
        </div>

        <form method="post" enctype="multipart/form-data"
              action="<?= isset($hero) ? base_url('hero/update/' . $hero['id']) : base_url('hero/store') ?>">
          <div class="card-body">
            <div class="form-group">
              <label>Hero Name</label>
              <input type="text" class="form-control" name="heroName" value="<?= $hero['hero_name'] ?? '' ?>" required>
            </div>
            <div class="form-group">
              <label>Hero City</label>
              <input type="text" class="form-control" name="heroCity" value="<?= $hero['hero_city'] ?? '' ?>">
            </div>
            <div class="form-group">
              <label>Hero Address</label>
              <input type="text" class="form-control" name="heroAddress" value="<?= $hero['hero_address'] ?? '' ?>">
            </div>
            <div class="form-group">
              <label>Start Date</label>
              <input type="date" class="form-control" name="heroStartDate" value="<?= $hero['hero_start_date'] ?? '' ?>">
            </div>
            <div class="form-group">
              <label>End Date</label>
              <input type="date" class="form-control" name="heroEndDate" value="<?= $hero['hero_end_date'] ?? '' ?>">
            </div>
            <div class="form-group">
              <label>Hero Image</label><br>
              <?php if (!empty($hero['hero_file'])): ?>
                <img src="<?= base_url($hero['hero_file']) ?>" width="150" class="mb-2"><br>
              <?php endif; ?>
              <input type="file" name="heroFile" class="form-control">
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('hero') ?>" class="btn btn-secondary">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>