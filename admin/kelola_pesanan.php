<?php
include('config_query.php');
$db = new database();

$query = "SELECT o.*, l.nama_layanan 
          FROM orders o 
          LEFT JOIN layanan l ON o.layanan_id = l.id 
          ORDER BY o.created_at DESC";

$result = $db->koneksi->query($query);
?>

<?php include('template/header.php'); ?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Admin /</span> Kelola Pesanan
        </h4>

        <div class="card">
            <h5 class="card-header">Daftar Pesanan</h5>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama User</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Layanan</th>
                            <th>Tanggal Pesan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['nama_user'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['no_hp'] ?></td>
                                <td><?= $row['nama_layanan'] ?></td>
                                <td><?= $row['tanggal_pesan'] ?></td>
                                <td>
                                    <?php
                                    $badge_color = 'secondary';
                                    if ($row['status'] == 'Pending')
                                        $badge_color = 'warning';
                                    elseif ($row['status'] == 'Diproses')
                                        $badge_color = 'info';
                                    elseif ($row['status'] == 'Selesai')
                                        $badge_color = 'success';
                                    ?>
                                    <span class="badge bg-<?= $badge_color ?>"><?= $row['status'] ?></span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item"
                                                href="ubah_status.php?id=<?= $row['id'] ?>&status=pending">
                                                <i class="bx bx-time me-1"></i> Pending
                                            </a>
                                            <a class="dropdown-item"
                                                href="ubah_status.php?id=<?= $row['id'] ?>&status=diproses">
                                                <i class="bx bx-loader me-1"></i> Diproses
                                            </a>
                                            <a class="dropdown-item"
                                                href="ubah_status.php?id=<?= $row['id'] ?>&status=selesai">
                                                <i class="bx bx-check-circle me-1"></i> Selesai
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="hapus_pesanan.php?id=<?= $row['id'] ?>"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="bx bx-trash me-1"></i> Hapus
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('template/footer.php'); ?>