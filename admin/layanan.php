<?php
include("template/header.php");
include("config_query.php");
$db = new database();
$data_layanan = $db->tampil_layanan();
?>
<!-- Content -->

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Layanan/</span></h4>



    <!-- Responsive Table -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <div class="row">
                    <div class="col-lg-6">
                        <h5>Daftar Layanan</h5>
                    </div>
                    <div class="col-lg-6">
                        <div class="float-end">
                            <a href="tambah_data.php" class="btn btn-primary">
                                <i class="bx bx-plus"></i>
                                Tambah Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr class="text-nowrap">
                            <th class="text-center bg-primary text-white">No</th>
                            <th class="text-center bg-primary text-white">Gambar </th>
                            <th class="text-center bg-primary text-white">Nama Layanan</th>
                            <th class="text-center bg-primary text-white">Deskripsi</th>
                            <th class="text-center bg-primary text-white">Harga</th>
                            <th class="text-center bg-primary text-white">durasi</th>
                            <th class="text-center bg-primary text-white">tanggal</th>
                            <th class="text-center bg-primary text-white">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($data_layanan == '0') {
                            echo '<tr><td>Data Tidak Tersedia!</td></tr>';
                        } else {
                            $number = 1;
                            foreach ($data_layanan as $row) {
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <?= $number++; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="../files/<?= $row['gambar']; ?>" target="_blank">
                                            <img src="../files/<?= $row['gambar']; ?>" class="img-thumbnail rounded"
                                                style="max-width: 120px; max-height: 60px;" />
                                        </a>
                                    </td>
                                    <td class="text-center"><?= $row['nama_layanan']; ?></td>
                                    <td class="text-center"><?= $row['deskripsi']; ?></td>
                                    <td class="text-center"><?= $row['harga']; ?></td>
                                    <td class="text-center"><?= $row['durasi']; ?></td>
                                    <td class="text-center"><?= $row['created_at']; ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="proses_aksi.php?id=<?= $row['id']; ?>&aksi=delete"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Apakah anda yakin akan menghapus artikel ini');">Hapus</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--/ Responsive Table -->
</div>
<!-- / Content -->
<?php
include("template/footer.php");
?>