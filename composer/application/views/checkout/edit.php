<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Edit Checkout</h1>

    <div class="row mb-3">
        <div class="col md-12">
            <a href="<?= base_url(); ?>checkout" class="btn btn-warning btn-icon-split">
                <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
                <span class="text">Back</span>
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Checkout</h6>
        </div>
        <div class="card-body">
            <form action="" method="post">

                <div class="mb-3">
                    <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
                    <input type="text" name="nama_pembeli" id="nama_pembeli" class="form-control" required value="<?= $checkout['nama_pembeli']; ?>">
                    <small class="form-text text-danger"><?= form_error('nama_pembeli'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="kode_sepatu" class="form-label">Kode Sepatu</label>
                    <select name="kode_sepatu" class="form-control" required>
                        <option value="<?= $checkout['kode_sepatu']; ?>"><?= $checkout['kode_sepatu']; ?></option>
                        <?php foreach ($sepatu as $sepatu) : ?>
                        <option value="<?= $sepatu['kode_sepatu']; ?>">
                            <?= $sepatu['kode_sepatu']; ?> | <?= $sepatu['nama_sepatu']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-danger"><?= form_error('kode_sepatu'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" class="form-control" required value="<?= $checkout['jumlah']; ?>">
                    <small class="form-text text-danger"><?= form_error('jumlah'); ?></small>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="<?= $checkout['status']; ?>"><?= $checkout['status']; ?></option>
                        <option value="Lunas">Lunas</option>
                        <option value="Belum Lunas">Belum Lunas</option>
                    </select>
                    <small class="form-text text-danger"><?= form_error('status'); ?></small>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>
