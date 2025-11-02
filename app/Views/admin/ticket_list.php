<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= esc($title) ?></h1>
    </div>
  </section>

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
          <h3 class="card-title">Daftar Ticket List</h3>
          <div class="card-tools">
            <a href="<?= base_url('ticket-list/create') ?>" class="btn btn-sm btn-primary">
              <i class="fas fa-plus"></i> Tambah Ticket List
            </a>
          </div>
        </div>

        <div class="card-body">
          <table id="ticketListTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Ticket</th>
                <th>List Name</th>
                <th>Text</th>
                <th>Price</th>
                <th>Include</th>
                <th>URL</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($ticketLists)): ?>
                <?php $no = 1; foreach ($ticketLists as $list): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($list['ticket_text'] ?? '-') ?></td>
                    <td><?= esc($list['list_name']) ?></td>
                    <td><?= esc($list['list_text']) ?></td>
                    <td><?= esc($list['list_price']) ?></td>
                    <td><?= esc($list['list_include']) ?></td>
                    <td><a href="<?= esc($list['list_url']) ?>" target="_blank">Link</a></td>
                    <td><?= date('Y-m-d', strtotime($list['created_at'])) ?></td>
                    <td>
                      <a href="<?= base_url('ticket-list/edit/' . $list['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                      <a href="<?= base_url('ticket-list/delete/' . $list['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="9" class="text-center">Belum ada data ticket list</td></tr>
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
    $('#ticketListTable').DataTable({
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
