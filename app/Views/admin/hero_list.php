<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Hero Banner List</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Hero Banner</li>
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
          <h3 class="card-title">Daftar Hero Banner</h3>
          <div class="card-tools">
            <a href="<?= base_url('hero/create') ?>" class="btn btn-sm btn-primary">
              <i class="fas fa-plus"></i> Tambah Hero
            </a>
          </div>
        </div>

        <div class="card-body">
          <table id="heroTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Hero Code</th>
                <th>Hero Name</th>
                <th>City</th>
                <th>Address</th>
                <th>Start</th>
                <th>End</th>
                <th>Image</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($heroes)): ?>
                <?php $no = 1; foreach ($heroes as $hero): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($hero['hero_code']) ?></td>
                    <td><?= esc($hero['hero_name']) ?></td>
                    <td><?= esc($hero['hero_city']) ?></td>
                    <td><?= esc($hero['hero_address']) ?></td>
                    <td><?= esc($hero['hero_start_date']) ?></td>
                    <td><?= esc($hero['hero_end_date']) ?></td>
                    <td>
                      <?php if (!empty($hero['hero_file'])): ?>
                        <img src="<?= base_url($hero['hero_file']) ?>" alt="Hero Image" width="100">
                      <?php else: ?>
                        <span class="text-muted">No Image</span>
                      <?php endif; ?>
                    </td>
                    <td><?= date('Y-m-d', strtotime($hero['created_at'])) ?></td>
                    <td>
                      <a href="<?= base_url('hero/edit/' . $hero['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                      <a href="<?= base_url('hero/delete/' . $hero['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="10" class="text-center">Belum ada data hero</td></tr>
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
    $('#heroTable').DataTable({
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
