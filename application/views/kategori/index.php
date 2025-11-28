            <!-- Begin Page Content -->
            <div class="container-fluid">

              <!-- Page Heading -->
              <h1 class="h3 mb-2 text-gray-800">Data Master Kategori</h1>
              <p class="mb-4">Master Data Kategori Berisi Data Seluruh Pengguna Dari Aplikasi SHOES STORE!!</p>

              <div class="row mb-3">
                <div class="col md-12">
                  <a href="<?= base_url(); ?>kategori/tambah" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                      <i class="fas fa-book-medical"></i>
                    </span>
                    <span class="text">Data Add</span>
                  </a>
                </div>
              </div>
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">DataTables Kategori</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama Kategori</th>
                          <th>Process</th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                          <th>No</th>
                          <th>Nama Kategori</th>
                          <th>Process</th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php $i = 0; ?>
                        <?php foreach ($kategori as $kategori) : ?>
                          <tr>
                            <td><?= $i; ?></td>
                            <td><?= $kategori['nama_kat']; ?></td>
                            <td>
                              <a href="<?= base_url(); ?>kategori/edit/<?= $kategori['id_kat']; ?>" class="btn btn-success btn-circle">
                                <i class="fas fa-book-open"></i>
                              </a> |
                              <a href="<?= base_url(); ?>kategori/hapus/<?= $kategori['id_kat']; ?>" class="btn btn-danger btn-circle" onclick="return confirm('Are You Sure...?')">
                                <i class="fas fa-book-dead"></i>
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