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
          <h3 class="card-title">Form Ticket List</h3>
        </div>

        <form method="post" action="<?= isset($ticketList) ? base_url('ticket-list/update/' . $ticketList['id']) : base_url('ticket-list/store') ?>">
          <div class="card-body">

            <div class="form-group">
              <label>Pilih Ticket</label>
              <select name="ticketId" class="form-control" required>
                <option value="">-- Pilih Ticket --</option>
                <?php foreach ($tickets as $ticket): ?>
                  <option value="<?= $ticket['id'] ?>" <?= isset($ticketList) && $ticketList['ticket_id'] == $ticket['id'] ? 'selected' : '' ?>>
                    <?= esc($ticket['ticket_text']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label>List Name</label>
              <input type="text" class="form-control" name="listName" value="<?= $ticketList['list_name'] ?? '' ?>" required>
            </div>

            <div class="form-group">
              <label>List Text</label>
              <textarea class="form-control" name="listText" rows="3"><?= $ticketList['list_text'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
              <label>List Price</label>
              <input type="text" class="form-control" name="listPrice" value="<?= $ticketList['list_price'] ?? '' ?>">
            </div>

            <div class="form-group">
              <label>List Include</label>
              <textarea class="form-control" name="listInclude" rows="2"><?= $ticketList['list_include'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
              <label>List URL</label>
              <input type="text" class="form-control" name="listUrl" value="<?= $ticketList['list_url'] ?? '' ?>">
            </div>

          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('ticket-list') ?>" class="btn btn-secondary">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
