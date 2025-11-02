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
          <h3 class="card-title">Daftar Event List</h3>
          <div class="card-tools">
            <a href="<?= base_url('event-list/create') ?>" class="btn btn-sm btn-primary">
              <i class="fas fa-plus"></i> Tambah Event List
            </a>
          </div>
        </div>

        <div class="card-body">
          <table id="eventListTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Event</th>
                <th>Artis</th>
                <th>Tempat</th>
                <th>Waktu</th>
                <th>Deskripsi</th>
                <th>Subtext</th>
                <th>URL</th>
                <th>Gambar</th>
                <th>Dibuat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($eventLists)): ?>
                <?php $no = 1; foreach ($eventLists as $list): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($list['event_name'] ?? '-') ?></td>
                    <td><?= esc($list['list_artist']) ?></td>
                    <td><?= esc($list['list_place']) ?></td>
                    <td><?= esc($list['list_time_start']) ?> - <?= esc($list['list_time_end']) ?></td>
                    <td><?= esc($list['list_text']) ?></td>
                    <td><?= esc($list['list_subtext']) ?></td>
                    <td>
                      <?php if (!empty($list['list_url'])): ?>
                        <a href="<?= esc($list['list_url']) ?>" target="_blank">Link</a>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if (!empty($list['list_image'])): ?>
                        <img src="<?= base_url($list['list_image']) ?>" alt="Image" width="80">
                      <?php else: ?>
                        <span class="text-muted">No Image</span>
                      <?php endif; ?>
                    </td>
                    <td><?= date('Y-m-d', strtotime($list['created_at'])) ?></td>
                    <td>
                      <a href="<?= base_url('event-list/edit/' . $list['id']) ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="<?= base_url('event-list/delete/' . $list['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="11" class="text-center">Belum ada data event list</td></tr>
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
    $('#eventListTable').DataTable({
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
