<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800">Add Master Sepatu</h1>

  <div class="row mb-3">
    <div class="col md-12">
      <a href="<?= base_url(); ?>sepatu" class="btn btn-warning btn-icon-split">
        <span class="icon text-white-50">
          <i class="fas fa-arrow-left"></i>
        </span>
        <span class="text">Back</span>
      </a>
    </div>
  </div>
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Add Data Tables Sepatu</h6>
    </div>
    <div class="card-body">
      <form action="" method="post" id="form_advanced_validation">

        <div class="mb-3">
          <label for="kode_sepatu" class="form-label">Kode Sepatu</label>
          <input type="text" name="kode_sepatu" id="kode_sepatu" class="form-control" required value="<?= $sepatu['kode_sepatu']; ?>">
          <small class="form-text text-danger"><?= form_error('kode_sepatu'); ?></small>
        </div>

        <div class="mb-3">
            <label for="id" class="form-label">Id Brand</label>
            <select name="id_brand" class="form-control show-tick ms select2" data-placeholder="Select">
                 <option>
                    <--PILIH-->
                </option>
                <?php foreach ($brand as $brand) : ?>
                    <option value="<?= $brand['id_brand']; ?>"><?= $brand['id_brand']; ?> | <?= $brand['nama_brand']; ?></option>
                <?php endforeach; ?>
            </select>
            <small class="form-text text-danger"><?= form_error('Brand');  ?></small>
        </div>

        <div class="mb-3">
            <label for="id" class="form-label">Id Kategori</label>
            <select name="id_kat" class="form-control show-tick ms select2" data-placeholder="Select">
                 <option>
                    <--PILIH-->
                </option>
                <?php foreach ($kategori as $kategori) : ?>
                    <option value="<?= $kategori['id_kat']; ?>"><?= $kategori['id_kat']; ?> | <?= $kategori['nama_kat']; ?></option>
                <?php endforeach; ?>
            </select>
            <small class="form-text text-danger"><?= form_error('Brand');  ?></small>
        </div>
       
        <div class="mb-3">
            <label for="id" class="form-label">Id Petugas</label>
            <select name="id_pet" class="form-control show-tick ms select2" data-placeholder="Select">
                 <option>
                    <--PILIH-->
                </option>
                <?php foreach ($petugas as $petugas) : ?>
                    <option value="<?= $petugas['id_pet']; ?>"><?= $petugas['id_pet']; ?> | <?= $petugas['username']; ?></option>
                <?php endforeach; ?>
            </select>
            <small class="form-text text-danger"><?= form_error('Brand');  ?></small>
        </div>
       
        <div class="mb-3">
          <label for="nama_sepatu" class="form-label">Nama Sepatu</label>
          <input type="text" name="nama_sepatu" id="nama_sepatu" class="form-control" required value="<?= $sepatu['nama_sepatu']; ?>">
          <small class="form-text text-danger"><?= form_error('nama_sepatu'); ?></small>
        </div>

        <div class="mb-3">
          <label for="barang_masuk" class="form-label">Barang Masuk</label>
          <input type="text" name="barang_masuk" id="barang_masuk" class="form-control" required value="<?= $sepatu['barang_masuk']; ?>">
          <small class="form-text text-danger"><?= form_error('barang_masuk'); ?></small>
        </div>

        <div class="mb-3">
          <label for="harga" class="form-label">Harga</label>
          <input type="text" name="harga" id="harga" class="form-control" required value="<?= $sepatu['harga']; ?>">
          <small class="form-text text-danger"><?= form_error('harga'); ?></small>
        </div>

        <div class="mb-3">
          <label for="jumlah" class="form-label">Jumlah</label>
          <input type="text" name="jumlah" id="jumlah" class="form-control" required value="<?= $sepatu['jumlah']; ?>">
          <small class="form-text text-danger"><?= form_error('jumlah'); ?></small>
        </div>
        <div class="mb-3">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>





</div>