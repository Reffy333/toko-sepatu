            <!-- Begin Page Content -->
            <div class="container-fluid">

              <!-- Page Heading -->
              <h1 class="h3 mb-2 text-gray-800">Data Master Petugas</h1>
              <p class="mb-4">Master Data Petugas Berisi Data Seluruh Pengguna Dari Aplikasi Apotik Ini!!</p>

              <div class="row mb-3">
                <div class="col md-12">
                  <a href="<?= base_url(); ?>petugas/tambah" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                      <i class="fas fa-user-plus"></i>
                    </span>
                    <span class="text">Data Add</span>
                  </a>
                </div>
              </div>
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">DataTables Petugas</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama Petugas</th>
                          <th>Password</th>
                          <th>Level</th>
                          <th>Process</th>
                        </tr>
                      </thead>
                      <tfoot>
                        <tr>
                          <th>No</th>
                          <th>Nama Petugas</th>
                          <th>Password</th>
                          <th>Level</th>
                          <th>Process</th>
                        </tr>
                      </tfoot>
                      <tbody>
                        <?php $i = 0; ?>
                        <?php foreach ($petugas as $petugas) : ?>
                          <tr>
                            <td><?= $i; ?></td>
                            <td><?= $petugas['username']; ?></td>
                            <td><?= $petugas['password']; ?></td>
                            <td><?= $petugas['level']; ?></td>
                            <td>
                              <a href="<?= base_url(); ?>petugas/edit/<?= $petugas['id_pet']; ?>" class="btn btn-success btn-circle">
                                <i class="fas fa-user-edit"></i>
                              </a> |
                              <a href="<?= base_url(); ?>petugas/hapus/<?= $petugas['id_pet']; ?>" class="btn btn-danger btn-circle" onclick="return confirm('Honkidesu ka...?')">
                                <i class="fas fa-user-minus"></i>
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