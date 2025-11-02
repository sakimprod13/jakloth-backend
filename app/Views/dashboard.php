<?= $this->include('layouts/header') ?>
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
      <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>General Form</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">General Form</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Hero Content</h3>
              </div>

              <form role="form" method="post" action="<?= base_url('dashboard/save') ?>" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="heroName">Hero Name</label>
                    <input type="text" class="form-control" id="heroName" name="heroName" placeholder="Enter name">
                  </div>
                  <div class="form-group">
                    <label for="heroCity">Hero City</label>
                    <input type="text" class="form-control" id="heroCity" name="heroCity" placeholder="Enter city">
                  </div>
                  <div class="form-group">
                    <label for="heroAddress">Hero Address</label>
                    <input type="text" class="form-control" id="heroAddress" name="heroAddress" placeholder="Enter address">
                  </div>
                  <div class="form-group">
                    <label for="heroStartDate">Hero Start Date</label>
                    <input type="date" class="form-control" id="heroStartDate" name="heroStartDate">
                  </div>
                  <div class="form-group">
                    <label for="heroEndDate">Hero End Date</label>
                    <input type="date" class="form-control" id="heroEndDate" name="heroEndDate">
                  </div>
                  <div class="form-group">
                    <label for="heroFile">File input</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="heroFile" name="heroFile">
                        <label class="custom-file-label" for="heroFile">Choose file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text">Upload</span>
                      </div>
                    </div>
                  </div>                
                </div>

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

<?= $this->include('layouts/footer') ?>
