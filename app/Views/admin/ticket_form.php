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
          <h3 class="card-title">Form Ticket</h3>
        </div>

        <form method="post" action="<?= isset($ticket) ? base_url('ticket/update/' . $ticket['id']) : base_url('ticket/store') ?>">
          <div class="card-body">
            <div class="form-group">
              <label>Ticket Text</label>
              <input type="text" class="form-control" name="ticketText" value="<?= $ticket['ticket_text'] ?? '' ?>" required>
            </div>

            <div class="form-group">
              <label>Ticket Subtext</label>
              <textarea class="form-control" name="ticketSubtext" rows="4"><?= $ticket['ticket_subtext'] ?? '' ?></textarea>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('ticket') ?>" class="btn btn-secondary">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
