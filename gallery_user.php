<?php
include('koneksi.php');
include('admin/config_query.php');
$db = new database();
$data_gallery = $db->tampil_gallery();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Fotografi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>
    <?php include('header.php'); ?>

    <div class="container py-5">
        <h1 class="text-center mb-5">Portfolio Kami</h1>

        <div class="row">
            <?php if ($data_gallery != '0'): ?>
                <?php foreach ($data_gallery as $gallery): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php
                            $imagePath = 'files/' . basename($gallery['gambar']);
                            if (!empty($gallery['gambar']) && file_exists($imagePath)): ?>
                                <img src="<?= $imagePath ?>" class="card-img-top" alt="<?= $gallery['judul'] ?>">
                            <?php else: ?>
                                <img src="assets/img/placeholder.jpg" class="card-img-top" alt="Placeholder">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= $gallery['judul'] ?></h5>
                                <p class="card-text"><?= $gallery['deskripsi'] ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada foto tersedia saat ini.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include('footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>