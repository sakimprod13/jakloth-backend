<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1><?= esc($title) ?></h1>
      <a href="<?= base_url('event') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <?php
        $isEdit = isset($event);
        $actionUrl = $isEdit ? base_url('event/update/' . $event['id']) : base_url('event/store');
      ?>

      <form action="<?= $actionUrl ?>" method="post">
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <label>Nama Event</label>
              <input type="text" name="eventName" class="form-control"
                     value="<?= $isEdit ? esc($event['event_name']) : '' ?>" required>
            </div>

            <div class="form-group">
              <label>Tanggal Event (format integer)</label>
              <input type="number" name="eventDate" class="form-control"
                     value="<?= $isEdit ? esc($event['event_date']) : '' ?>" required>
              <small class="form-text text-muted">Gunakan format UNIX timestamp atau angka representatif tanggal.</small>
            </div>
          </div>

          <div class="card-footer text-right">
            <button type="submit" class="btn btn-success">
              <i class="fas fa-save"></i> Simpan
            </button>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>
