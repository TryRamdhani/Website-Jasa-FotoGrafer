<?php
include('template/header.php');
include('config_query.php');
$db = new database();

// Get order statistics
$pending_orders = $db->count_orders('pending');
$confirmed_orders = $db->count_orders('confirmed');
$completed_orders = $db->count_orders('completed');
$total_orders = $pending_orders + $confirmed_orders + $completed_orders;

// Get all orders
$orders = $db->get_all_orders();
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

    <?php
// Get additional statistics
$active_services = $db->count_active_services();
$gallery_items = $db->count_gallery_items();
$total_revenue = $db->get_total_revenue();
?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Orders</h5>
                <h2 class="mb-0"><?= $total_orders ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Pending</h5>
                <h2 class="mb-0"><?= $pending_orders ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Confirmed</h5>
                <h2 class="mb-0"><?= $confirmed_orders ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Completed</h5>
                <h2 class="mb-0"><?= $completed_orders ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mt-3">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h5 class="card-title">Active Services</h5>
                <h2 class="mb-0"><?= $active_services ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mt-3">
        <div class="card bg-dark text-white">
            <div class="card-body">
                <h5 class="card-title">Gallery Items</h5>
                <h2 class="mb-0"><?= $gallery_items ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mt-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">Total Revenue</h5>
                <h2 class="mb-0">Rp <?= number_format($total_revenue, 0, ',', '.') ?></h2>
            </div>
        </div>
    </div>
</div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Recent Orders</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= $order['customer_name'] ?></td>
                            <td><?= $order['service_name'] ?></td>
                            <td><?= date('d M Y', strtotime($order['order_date'])) ?></td>
                            <td>Rp <?= number_format($order['amount'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $order['status'] == 'pending' ? 'warning' : 
                                    ($order['status'] == 'confirmed' ? 'info' : 'success')
                                ?> text-white">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_order.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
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