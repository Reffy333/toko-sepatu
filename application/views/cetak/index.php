<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
    <!-- CSS Ku -->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/bootstrap/css/admin.css">
    <!-- fontawesome -->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/fontawesome/css/all.min.css">
    <link rel="icon" href="<?= base_url(); ?>assets/img/shoes 1.png">
    <title><?= $judul; ?></title>
</head>

<body onload="window.print();" layout="potrait" background="body.jpg">
    <center>
        <img src="<?= base_url(); ?>assets/img/shoes 1.png" alt="" width="200px" height="200px">
        <h1>Laporan Data </h1>
        <h2>SHOES STORE</h2>
    </center>
    <table class="table table-striped">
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
        <tbody>
            <?php $i = 1; ?>
            <?php foreach ($cetak as $cetak) : ?>
                <tr>
                    <th scope="row"><?= $i; ?></th>
                    <td><?= $cetak['kode_sepatu'] ?></td>
                    <td><?= $cetak['nama_brand'] ?></td>
                    <td><?= $cetak['alamat'] ?></td>
                    <td><?= $cetak['no_telp'] ?></td>
                    <td><?= $cetak['username'] ?></td>
                    <td><?= $cetak['nama_kat'] ?></td>
                    <td><?= $cetak['nama_sepatu'] ?></td>
                    <td><?= $cetak['barang_masuk'] ?></td>
                    <td>Rp. <?= $cetak['harga'] ?></td>
                    <td><?= $cetak['jumlah'] ?></td>
                </tr>
                <?php $i++; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>Mengetahui,</p>
    <p>Penjaga Toko Shoes Store</p>
    <br>
    <br>
    <p> ------------------------------</p>
</body>

</html>