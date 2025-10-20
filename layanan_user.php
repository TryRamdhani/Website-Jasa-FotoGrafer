<?php
include('koneksi.php');
include('admin/config_query.php');
$db = new database();
$data_layanan = $db->tampil_layanan();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Fotografi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>
    <?php include('header.php'); ?>

    <div class="container py-5">
        <h1 class="text-center mb-5">Layanan Fotografi Kami</h1>

        <div class="row">
            <?php if ($data_layanan != '0'): ?>
                <?php foreach ($data_layanan as $layanan): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php
                            $imagePath = 'files/' . $layanan['gambar'];
                            if (!empty($layanan['gambar']) && file_exists($imagePath)): ?>
                                <img src="<?= $imagePath ?>" class="card-img-top" alt="<?= $layanan['nama_layanan'] ?>">
                            <?php else: ?>
                                <img src="assets/img/placeholder.jpg" class="card-img-top" alt="Placeholder">
                            <?php endif; ?>

                            <div class="card-body">
                                <h5 class="card-title"><?= $layanan['nama_layanan'] ?></h5>
                                <p class="card-text"><?= substr($layanan['deskripsi'], 0, 100) ?>...</p>
                                <p class="text-primary fw-bold">Rp <?= number_format($layanan['harga'], 0, ',', '.') ?></p>
                            </div>
                            <div class="card-footer bg-white">
                                <a href="detail_layanan.php?id=<?= isset($layanan['id']) ? $layanan['id'] : '' ?>"
                                    class="btn btn-primary w-100">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada layanan tersedia saat ini.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include('footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>