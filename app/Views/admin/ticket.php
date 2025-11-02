<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Ticket List</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Ticket</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= session()->getFlashdata('success') ?>
          <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Ticket</h3>
          <div class="card-tools">
            <a href="<?= base_url('ticket/create') ?>" class="btn btn-sm btn-primary">
              <i class="fas fa-plus"></i> Tambah Ticket
            </a>
          </div>
        </div>

        <div class="card-body">
          <table id="ticketTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Ticket Text</th>
                <th>Subtext</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($tickets)): ?>
                <?php $no = 1; foreach ($tickets as $ticket): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($ticket['ticket_text']) ?></td>
                    <td><?= esc($ticket['ticket_subtext']) ?></td>
                    <td><?= date('Y-m-d', strtotime($ticket['created_at'])) ?></td>
                    <td>
                      <a href="<?= base_url('ticket/edit/' . $ticket['id']) ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="<?= base_url('ticket/delete/' . $ticket['id']) ?>" 
                         class="btn btn-sm btn-danger"
                         onclick="return confirm('Hapus data ticket ini?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="5" class="text-center">Belum ada data ticket</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<script>
  $(function () {
    $('#ticketTable').DataTable({
      responsive: true,
      autoWidth: false,
      pageLength: 10,
      language: {
        search: "Cari:",
        lengthMenu: "Tampilkan _MENU_ data per halaman",
        zeroRecords: "Tidak ditemukan data yang cocok",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty: "Tidak ada data",
      }
    });
  });
</script>
