<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Data Master Checkout</h1>
    <p class="mb-4">Master Data Checkout berisi data semua transaksi di SHOES STORE.</p>

    <div class="row mb-3">
        <div class="col md-12">
            <a href="<?= base_url(); ?>checkout/tambah" class="btn btn-primary btn-icon-split">
                <span class="icon text-white-50"><i class="fas fa-cart-plus"></i></span>
                <span class="text">Tambah Checkout</span>
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">DataTables Checkout</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pembeli</th>
                            <th>Kode Sepatu</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Process</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Nama Pembeli</th>
                            <th>Kode Sepatu</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Process</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php $i = 1; foreach ($checkout as $c) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $c['nama_pembeli']; ?></td>
                            <td><?= $c['kode_sepatu']; ?></td>
                            <td><?= $c['jumlah']; ?></td>
                            <td><?= $c['total_harga']; ?></td>
                            <td><?= $c['status']; ?></td>
                            <td>
                                <a href="<?= base_url(); ?>checkout/edit/<?= $c['id_checkout']; ?>" class="btn btn-success btn-circle">
                                    <i class="fas fa-edit"></i>
                                </a>
                                |
                                <a href="<?= base_url(); ?>checkout/hapus/<?= $c['id_checkout']; ?>" class="btn btn-danger btn-circle" onclick="return confirm('Yakin ingin menghapus data checkout ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
