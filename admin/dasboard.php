<?php
include('template/header.php');
include('config_query.php');
$db = new database();

// Get order statistics (status sesuai enum di database)
$pending_orders = $db->count_orders('Pending');
$diproses_orders = $db->count_orders('Diproses');
$selesai_orders = $db->count_orders('Selesai');
$total_orders = $pending_orders + $diproses_orders + $selesai_orders;

// Get all orders
$orders = $db->get_all_orders();
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

    <?php $gallery_items = $db->count_gallery_items(); ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Orders</h5>
                    <h2><?= $total_orders ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Pending</h5>
                    <h2><?= $pending_orders ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Diproses</h5>
                    <h2><?= $diproses_orders ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Selesai</h5>
                    <h2><?= $selesai_orders ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <h5>Gallery Items</h5>
                    <h2><?= $gallery_items ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Recent Orders</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Layanan</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= $order['nama_user'] ?></td>
                                <td><?= $order['layanan_id'] ?></td>
                                <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <?php
                                    $badge_color = 'secondary';
                                    if ($order['status'] == 'Pending')
                                        $badge_color = 'warning';
                                    elseif ($order['status'] == 'Diproses')
                                        $badge_color = 'info';
                                    elseif ($order['status'] == 'Selesai')
                                        $badge_color = 'success';
                                    ?>
                                    <span class="badge bg-<?= $badge_color ?>"><?= $order['status'] ?></span>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('template/footer.php'); ?>