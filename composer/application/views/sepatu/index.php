            <!-- Begin Page Content -->
            <div class="container-fluid">

              <!-- Page Heading -->
              <h1 class="h3 mb-2 text-gray-800">Data Master Sepatu</h1>
              <p class="mb-4">Master Data Sepatu Berisi Data Seluruh Pengguna Dari Aplikasi SHOES STORE Ini!!</p>

              <div class="row mb-3">
                <div class="col md-12">
                  <a href="<?= base_url(); ?>sepatu/tambah" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                      <i class="fas fa-briefcase-medical"></i>
                    </span>
                    <span class="text">Data Add</span>
                  </a>
                </div>
              </div>
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Data Tables Sepatu</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Kode Sepatu</th>
                          <th>ID Brand</th>
                          <th>ID Kategori</th>
                          <th>ID Petugas</th>
                          <th>Nama Sepatu</th>
                          <th>Barang Masuk </th>
                          <th>Harga </th>
                          <th>Jumlah </th>
                          <th>Process</th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                          <th>No</th>
                          <th>Kode Sepatu</th>
                          <th>ID Brand</th>
                          <th>ID Kategori</th>
                          <th>ID Petugas</th>
                          <th>Nama Sepatu</th>
                          <th>Barang Masuk </th>
                          <th>Harga </th>
                          <th>Jumlah </th>
                          <th>Process</th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($sepatu as $sepatu) : ?>
                          <tr>
                            <td><?= $i; ?></td>
                            <td><?= $sepatu['kode_sepatu']; ?></td>
                            <td><?= $sepatu['id_brand']; ?></td>
                            <td><?= $sepatu['id_kat']; ?></td>
                            <td><?= $sepatu['id_pet']; ?></td>
                            <td><?= $sepatu['nama_sepatu']; ?></td>
                            <td><?= $sepatu['barang_masuk']; ?></td>
                            <td><?= $sepatu['harga']; ?></td>
                            <td><?= $sepatu['jumlah']; ?></td>
                            <td>
                              <a href="<?= base_url(); ?>sepatu/edit/<?= $sepatu['kode_sepatu']; ?>" class="btn btn-success btn-circle">
                                <i class="fas fa-laptop-medical"></i>
                              </a> |
                              <a href="<?= base_url(); ?>sepatu/hapus/<?= $sepatu['kode_sepatu']; ?>" class="btn btn-danger btn-circle" onclick="return confirm('Are You Sure...?')">
                                <i class="fas fa-file-medical-alt"></i>
                              </a>
                            </td>
                          </tr>
                          <?php $i++; ?>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>