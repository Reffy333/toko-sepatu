            <!-- Begin Page Content -->
            <div class="container-fluid">

              <!-- Page Heading -->
              <h1 class="h3 mb-2 text-gray-800">Data Master Laporan</h1>
              <p class="mb-4">Master Data Laporan Berisi Data Seluruh Pengguna Dari Aplikasi SHOES STORE Ini!!</p>

              <div class="row mb-3">
                <div class="col md-12">
                  <a href="<?= base_url(); ?>cetak" target="_blank" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                    <i class="fas fa-file-upload"></i>
                    </span>
                    <span class="text">Cetak Laporan</span>
                  </a>
                </div>
              </div>
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">DataTables Laporan</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Kode Sepatu</th>
                          <th>Nama Brand</th>
                          <th>Alamat Brand</th>
                          <th>No Telp</th>
                          <th>Nama Petugas</th>
                          <th>Nama Kategori</th>
                          <th>Nama Sepatu</th>
                          <th>Barang Masuk </th>
                          <th>Harga </th>
                          <th>Jumlah </th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                        <th>No</th>
                          <th>Kode Sepatu</th>
                          <th>Nama Brand</th>
                          <th>Alamat Brand</th>
                          <th>No Telp</th>
                          <th>Nama Petugas</th>
                          <th>Nama Kategori</th>
                          <th>Nama Sepatu</th>
                          <th>Barang Masuk </th>
                          <th>Harga </th>
                          <th>Jumlah </th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($laporan as $laporan) : ?>
                          <tr>
                            <td><?= $i; ?></td>
                            <td><?= $laporan['kode_sepatu']; ?></td>
                            <td><?= $laporan['nama_brand']; ?></td>
                            <td><?= $laporan['alamat']; ?></td>
                            <td><?= $laporan['no_telp']; ?></td>
                            <td><?= $laporan['username']; ?></td>
                            <td><?= $laporan['nama_kat']; ?></td>
                            <td><?= $laporan['nama_sepatu']; ?></td>
                            <td><?= $laporan['barang_masuk']; ?></td>
                            <td><?= $laporan['harga']; ?></td>
                            <td><?= $laporan['jumlah']; ?></td>
                          </tr>
                          <?php $i++; ?>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>