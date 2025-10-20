<?php
include('koneksi.php');
include('admin/config_query.php');

$db = new database();
$layanan_id = $_GET['layanan_id'];
$layanan = $db->get_by_id($layanan_id);

if (empty($layanan)) {
    header("Location: layanan_user.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $tanggal_pesan = $_POST['tanggal_pesan'];
    $catatan = $_POST['catatan'];

    $query = "INSERT INTO orders (layanan_id, nama_user, email, no_hp, tanggal_pesan, catatan, status) 
              VALUES ('$layanan_id', '$nama', '$email', '$no_hp', '$tanggal_pesan', '$catatan', 'pending')";

    if ($db->koneksi->query($query)) {
        header("Location: layanan_user.php?status=success&message=Pesanan berhasil dibuat");
    } else {
        $error = "Gagal membuat pesanan: " . $db->koneksi->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - <?= $layanan['nama_layanan'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>
    <?php include('header.php'); ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="mb-4">Form Pemesanan</h1>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><?= $layanan['nama_layanan'] ?></h5>
                        <p class="text-primary fw-bold">Rp <?= number_format($layanan['harga'], 0, ',', '.') ?></p>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">Nomor HP/WhatsApp</label>
                        <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_pesan" class="form-label">Tanggal Pemesanan</label>
                        <input type="date" class="form-control" id="tanggal_pesan" name="tanggal_pesan" required>
                    </div>
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Konfirmasi Pemesanan</button>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>