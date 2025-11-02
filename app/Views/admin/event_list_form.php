<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1><?= esc($title) ?></h1>
      <a href="<?= base_url('event-list') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <?php
        $isEdit = isset($eventList);
        $actionUrl = $isEdit ? base_url('event-list/update/' . $eventList['id']) : base_url('event-list/store');
      ?>

      <form action="<?= $actionUrl ?>" method="post" enctype="multipart/form-data">
        <div class="card">
          <div class="card-body">
            
            <div class="form-group">
              <label>Event</label>
              <select name="eventId" class="form-control" required>
                <option value="">-- Pilih Event --</option>
                <?php foreach ($events as $event): ?>
                  <option value="<?= $event['id'] ?>" <?= $isEdit && $eventList['event_id'] == $event['id'] ? 'selected' : '' ?>>
                    <?= esc($event['event_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label>Nama Artis</label>
              <input type="text" name="listArtist" class="form-control"
                     value="<?= $isEdit ? esc($eventList['list_artist']) : '' ?>" required>
            </div>

            <div class="form-group">
              <label>Tempat</label>
              <input type="text" name="listPlace" class="form-control"
                     value="<?= $isEdit ? esc($eventList['list_place']) : '' ?>" required>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Waktu Mulai</label>
                <input type="time" name="listTimeStart" class="form-control"
                       value="<?= $isEdit ? esc($eventList['list_time_start']) : '' ?>" required>
              </div>
              <div class="form-group col-md-6">
                <label>Waktu Selesai</label>
                <input type="time" name="listTimeEnd" class="form-control"
                       value="<?= $isEdit ? esc($eventList['list_time_end']) : '' ?>" required>
              </div>
            </div>

            <div class="form-group">
              <label>Deskripsi</label>
              <textarea name="listText" class="form-control" rows="3"><?= $isEdit ? esc($eventList['list_text']) : '' ?></textarea>
            </div>

            <div class="form-group">
              <label>Sub Deskripsi</label>
              <textarea name="listSubtext" class="form-control" rows="3"><?= $isEdit ? esc($eventList['list_subtext']) : '' ?></textarea>
            </div>

            <div class="form-group">
              <label>URL (Opsional)</label>
              <input type="text" name="listUrl" class="form-control"
                     value="<?= $isEdit ? esc($eventList['list_url']) : '' ?>">
            </div>

            <div class="form-group">
              <label>Gambar (Opsional)</label>
              <input type="file" name="listImage" class="form-control-file">
              <?php if ($isEdit && !empty($eventList['list_image'])): ?>
                <div class="mt-2">
                  <img src="<?= base_url($eventList['list_image']) ?>" alt="Current Image" width="120">
                </div>
              <?php endif; ?>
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
