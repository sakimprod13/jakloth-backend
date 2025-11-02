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
      <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= session()->getFlashdata('error') ?>
          <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Event</h3>
          <div class="card-tools">
            <a href="<?= base_url('event/create') ?>" class="btn btn-sm btn-primary">
              <i class="fas fa-plus"></i> Tambah Event
            </a>
          </div>
        </div>

        <div class="card-body">
          <table id="eventTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama Event</th>
                <th>Tanggal (int)</th>
                <th>Dibuat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($events)): ?>
                <?php $no = 1; foreach ($events as $row): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['event_name']) ?></td>
                    <td><?= esc($row['event_date']) ?></td>
                    <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                    <td>
                      <a href="<?= base_url('event/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                      <a href="<?= base_url('event/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus event ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="5" class="text-center">Belum ada data event</td></tr>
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
    $('#eventTable').DataTable({
      responsive: true,
      autoWidth: false,
      pageLength: 10,
      language: {
        search: "Cari:",
        lengthMenu: "Tampilkan _MENU_ data per halaman",
        zeroRecords: "Tidak ditemukan data yang cocok",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty: "Tidak ada data",
        paginate: {
          first: "Pertama",
          last: "Terakhir",
          next: "Berikutnya",
          previous: "Sebelumnya"
        }
      }
    });
  });
</script>
