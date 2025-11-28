<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800">Add Master Brand</h1>

  <div class="row mb-3">
    <div class="col md-12">
      <a href="<?= base_url(); ?>brand" class="btn btn-warning btn-icon-split">
        <span class="icon text-white-50">
          <i class="fas fa-arrow-left"></i>
        </span>
        <span class="text">Back</span>
      </a>
    </div>
  </div>
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Add Data Tables Brand</h6>
    </div>
    <div class="card-body">
      <form action="" method="post" id="form_advanced_validation">

        <div class="mb-3">
          <label for="nama_brand" class="form-label">Nama Brand</label>
          <input type="text" name="nama_brand" id="nama_brand" class="form-control" required value="<?= $brand['nama_brand']; ?>">
          <small class="form-text text-danger"><?= form_error('nama_brand'); ?></small>
        </div>

        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat Brand</label>
          <input type="alamat" name="alamat" id="alamat" class="form-control" required value="<?= $brand['alamat']; ?>">
          <small class="form-text text-danger"><?= form_error('alamat'); ?></small>
        </div>

        <div class="mb-3">
          <label for="no_telp" class="form-label">No Telp</label>
          <input type="text" name="no_telp" id="no_telp" class="form-control" required value="<?= $brand['no_telp']; ?>">
          <small class="form-text text-danger"><?= form_error('no_telp'); ?></small>
        </div>
        <div class="mb-3">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>





</div>