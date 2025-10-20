<?php
include('koneksi.php');
include('admin/config_query.php');

$db = new database();
if (!isset($_GET['id'])) {
    header("Location: layanan_user.php?error=invalid_id");
    exit();
}

$id = $_GET['id'];
$layanan = $db->get_by_id($id);

if (empty($layanan)) {
    header("Location: layanan_user.php?error=service_not_found");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Layanan - <?= $layanan['nama_layanan'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>
    <?php include('header.php'); ?>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-6">
                <?php
                $imagePath = 'files/' . $layanan['gambar'];
                if (!empty($layanan['gambar']) && file_exists($imagePath)): ?>
                    <img src="<?= $imagePath ?>" class="img-fluid rounded" alt="<?= $layanan['nama_layanan'] ?>">
                <?php else: ?>
                    <img src="assets/img/placeholder.jpg" class="img-fluid rounded" alt="Placeholder">
                <?php endif; ?>

            </div>
            <div class="col-md-6">
                <h1><?= $layanan['nama_layanan'] ?></h1>
                <p class="text-primary fw-bold h4">Rp <?= number_format($layanan['harga'], 0, ',', '.') ?></p>
                <p>Durasi: <?= $layanan['durasi'] ?> jam</p>

                <div class="mb-4">
                    <h3>Deskripsi Layanan</h3>
                    <p><?= nl2br($layanan['deskripsi']) ?></p>
                </div>

                <form action="form_pemesanan.php" method="get">
                    <input type="hidden" name="layanan_id" value="<?= $layanan['id'] ?>">
                    <button type="submit" class="btn btn-primary btn-lg w-100">Pesan Sekarang</button>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>