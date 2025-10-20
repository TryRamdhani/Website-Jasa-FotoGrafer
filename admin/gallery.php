<?php
include("template/header.php");
include("config_query.php");
$db = new database();
$data_gallery = $db->tampil_gallery();
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">Gallery Management</h4>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-<?= $_GET['status'] == 'success' ? 'success' : 'danger' ?> alert-dismissible fade show"
            role="alert">
            <?= $_GET['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gallery Items</h5>
            <a href="tambah_data_gallery.php?type=gallery" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>tambah gambar baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Deskripsi</th>
                            <th>kategori</th>
                            <!-- <th>Date Added</th> -->
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($data_gallery == '0') {
                            echo '<tr><td colspan="6" class="text-center">No gallery items found</td></tr>';
                        } else {
                            $number = 1;
                            foreach ($data_gallery as $row):
                                ?>
                                <tr>
                                    <td><?= $number++ ?></td>
                                    <td>
                                        <?php if (!empty($row['gambar'])): ?>
                                            <img src="../gallery/<?= $row['gambar'] ?>" alt="Gallery Image"
                                                style="max-width: 100px; max-height: 100px;">

                                        <?php else: ?>
                                            <span class="text-muted">No image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['deskripsi'] ?></td>
                                    <td><?= $row['kategori'] ?></td>
                                    <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="edit.php?id=<?= $row['id'] ?>&type=gallery" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="proses_aksi_gallery.php?aksi=delete&id=<?= $row['id'] ?>&type=gallery"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this item?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            endforeach;
                            ?>
                            <tr>
                                <td class="text-center">
                                    <?= $number++; ?>
                                </td>
                                <td class="text-center">
                                    <a href="../gallery/<?= $row['gambar']; ?>" target="_blank">
                                        <img src="../gallery/<?= $row['gambar']; ?>" class="img-thumbnail rounded"
                                            style="max-width: 120px; max-height: 60px;" />
                                    </a>
                                </td>
                                <td class="text-center"><?= $row['deskripsi']; ?></td>
                                <td class="text-center"><?= $row['kategori']; ?></td>
                                <td class="text-center"><?= $row['created_at']; ?></td>
                                <!-- <td class="text-center">
                                        <?php
                                        if ($row['updated_at'] == '') {
                                            echo date('d M Y H:i:s', strtotime($row['created_at']));
                                        } else {
                                            echo date('d M Y H:i:s', strtotime($row['updated_at']));
                                        }
                                        ?>
                                    </td> -->
                                <td>
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="proses_aksi_gallery.php?id=<?= $row['id']; ?>&aksi=delete"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Apakah anda yakin akan menghapus artikel ini');">Hapus</a>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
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