<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4 text-light"><i class="fas fa-shopping-cart"></i> Order History</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card rog-card">
            <div class="card-header rog-card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-blue"><i class="fas fa-list"></i> Your Orders</h5>
                <span class="badge bg-danger">Total Orders: <?php echo $stmt->rowCount(); ?></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-striped rog-table">
                        <thead class="table-header">
                            <tr>
                                <th><i class="fas fa-hashtag"></i> Order ID</th>
                                <th><i class="fas fa-dollar-sign"></i> Total</th>
                                <th><i class="fas fa-calendar-alt"></i> Order Date</th>
                                <th><i class="fas fa-info-circle"></i> Status</th>
                                <th><i class="fas fa-cogs"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><span class="text-blue">#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                                    <td><span class="text-blue">Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></span></td>
                                    <td><i class="fas fa-calendar-alt text-muted"></i> <?php echo date('d M Y', strtotime($row['created_at'] ?? 'now')); ?></td>
                                    <td>
                                        <?php
                                        $status = $row['status'];
                                        $statusClass = '';
                                        $statusText = '';
                                        switch ($status) {
                                            case 'pending': $statusClass = 'bg-warning'; $statusText = 'Pending'; break;
                                            case 'confirmed': $statusClass = 'bg-primary'; $statusText = 'Confirmed'; break;
                                            case 'shipped': $statusClass = 'bg-info'; $statusText = 'Shipped'; break;
                                            case 'delivered': $statusClass = 'bg-success'; $statusText = 'Delivered'; break;
                                            case 'selesai': $statusClass = 'bg-success'; $statusText = 'Selesai'; break;
                                            case 'cancelled': $statusClass = 'bg-danger'; $statusText = 'Cancelled'; break;
                                            default: $statusClass = 'bg-secondary'; $statusText = ucfirst($status);
                                        }
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="viewOrderDetails(<?php echo $row['id']; ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <?php if (in_array($status, ['shipped', 'delivered'])): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="mark_completed" value="1">
                                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" class="btn btn-outline-success btn-sm">
                                                        <i class="fas fa-check"></i> Selesai
                                                    </button>
                                                </form>
                                            <?php endif; ?>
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

    <div class="col-lg-4">
        <div class="card rog-card mb-4">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-blue"><i class="fas fa-chart-bar"></i> Order Status Summary</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-warning text-dark rounded">
                            <h4 class="mb-1">Pending</h4>
                            <small>Orders waiting</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-primary text-white rounded">
                            <h4 class="mb-1">Confirmed</h4>
                            <small>Ready to ship</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-info text-white rounded">
                            <h4 class="mb-1">Shipped</h4>
                            <small>In transit</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-success text-white rounded">
                            <h4 class="mb-1">Delivered</h4>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card rog-card mb-4">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-blue"><i class="fas fa-info-circle"></i> Order Tracking Tips</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Check status regularly</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Contact us for delays</li>

                    <li class="mb-2"><i class="fas fa-check text-success"></i> Save order IDs for reference</li>
                    <li class="mb-0"><i class="fas fa-check text-success"></i> Track shipping updates</li>
                </ul>
            </div>
        </div>

        <div class="card rog-card">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-blue"><i class="fas fa-question-circle"></i> Need Help?</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-danger" onclick="contactSupport()">
                        <i class="fas fa-headset"></i> Contact Support
                    </button>
                    <a href="index.php?page=customer/products" class="btn btn-warning">
                        <i class="fas fa-shopping-bag"></i> Shop More
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function viewOrderDetails(orderId) {
    
    alert('Order #' + orderId + ' details would be shown here.');
}

function contactSupport() {
    alert('Support contact: akbar24trk@mahasiswa.pcr.ac.id or call +6282164481510');
}
</script>

<style>
.rog-card {
    background: linear-gradient(135deg, #222 0%, #333 100%);
    border: 2px solid #1E90FF;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(30, 144, 255, 0.3);
}

.rog-card-header {
    background: linear-gradient(90deg, #1E90FF 0%, #6A0DAD 100%);
    border-bottom: 2px solid #1E90FF;
    color: white;
}

.rog-input {
    background: #333;
    border: 1px solid #1E90FF;
    color: white;
}

.rog-input:focus {
    background: #333;
    border-color: #6A0DAD;
    color: white;
    box-shadow: 0 0 10px rgba(106, 13, 173, 0.5);
}

.rog-table {
    background: #222;
    border: 1px solid #1E90FF;
}

.rog-table th {
    background: linear-gradient(90deg, #1E90FF 0%, #6A0DAD 100%);
    color: white;
    border: 1px solid #1E90FF;
}

.rog-table td {
    border: 1px solid #666;
    color: #fff;
}

.table-header th {
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.btn-outline-primary:hover {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.btn-outline-success:hover {
    background-color: #198754;
    border-color: #198754;
}
</style>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
