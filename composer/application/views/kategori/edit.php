<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800">Add Master Kategori</h1>

  <div class="row mb-3">
    <div class="col md-12">
      <a href="<?= base_url(); ?>kategori" class="btn btn-warning btn-icon-split">
        <span class="icon text-white-50">
          <i class="fas fa-arrow-left"></i>
        </span>
        <span class="text">Back</span>
      </a>
    </div>
  </div>
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Add Data Tables Kategori</h6>
    </div>
    <div class="card-body">
      <form action="" method="post" id="form_advanced_validation">
        <div class="mb-3">
          <label for="nama_kat" class="form-label">Nama Kategori</label>
          <input type="text" name="nama_kat" id="nama_kat" class="form-control" required value="<?= $kategori['nama_kat']; ?>">
          <small class="form-text text-danger"><?= form_error('nama_kat'); ?></small>
        </div>
        <div class="mb-3">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>





</div>