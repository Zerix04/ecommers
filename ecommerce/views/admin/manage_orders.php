<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4 text-purple"><i class="fas fa-shopping-cart"></i> Order Management</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card rog-card">
            <div class="card-header rog-card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-warning"><i class="fas fa-list"></i> Order List</h5>
                <span class="badge bg-danger">Total Orders: <?php echo $stmt->rowCount(); ?></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-striped rog-table">
                        <thead class="table-header">
                            <tr>
                                <th><i class="fas fa-hashtag"></i> Order ID</th>
                                <th><i class="fas fa-user"></i> Customer</th>
                                <th><i class="fas fa-dollar-sign"></i> Total</th>
                                <th><i class="fas fa-calendar-alt"></i> Order Date</th>
                                <th><i class="fas fa-info-circle"></i> Status</th>
                                <th><i class="fas fa-cogs"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><span class="text-warning">#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                                    <td><strong>User ID: <?php echo $row['user_id']; ?></strong></td>
                                    <td><span class="text-warning">Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></span></td>
                                    <td><i class="fas fa-calendar-alt text-muted"></i> <?php echo date('d M Y', strtotime($row['created_at'] ?? 'now')); ?></td>
                                    <td>
                                        <?php
                                        $status = $row['status'];
                                        $statusClass = '';
                                        switch ($status) {
                                            case 'pending': $statusClass = 'bg-warning'; break;
                                            case 'confirmed': $statusClass = 'bg-primary'; break;
                                            case 'shipped': $statusClass = 'bg-info'; break;
                                            case 'delivered': $statusClass = 'bg-success'; break;
                                            case 'completed': $statusClass = 'bg-dark'; break;
                                            case 'cancelled': $statusClass = 'bg-danger'; break;
                                            default: $statusClass = 'bg-secondary';
                                        }
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($status); ?></span>
                                    </td>
                                    <td>
                                        <?php
                                        $order_reviews = isset($reviews[$row['id']]) ? $reviews[$row['id']] : [];
                                        if (count($order_reviews) > 0) {
                                            echo '<div class="review-info">';
                                            echo '<small class="text-success"><i class="fas fa-star"></i> ' . count($order_reviews) . ' review(s)</small>';
                                            echo '<br><small class="text-muted">Avg: ' . number_format(array_sum(array_column($order_reviews, 'rating')) / count($order_reviews), 1) . '★</small>';
                                            echo '</div>';
                                        } else {
                                            echo '<span class="text-muted"><i class="fas fa-star-half-alt"></i> No reviews</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($status != 'selesai'): ?>
                                            <form method="POST" action="index.php?page=admin/manage_orders" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                                <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                                                <div class="input-group input-group-sm">
                                                    <select name="status" class="form-select rog-input">
                                                        <option value="pending" <?php echo ($status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="confirmed" <?php echo ($status == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                                        <option value="shipped" <?php echo ($status == 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                                                        <option value="delivered" <?php echo ($status == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                                                        <option value="cancelled" <?php echo ($status == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                                    </select>
                                                    <button type="submit" name="update_status" class="btn btn-primary btn-sm"><i class="fas fa-save"></i>Konfirmasi</button>
                                                </div>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-success"><i class="fas fa-check"></i> Selesai oleh Customer</span>
                                        <?php endif; ?>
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
                <h5 class="mb-0 text-warning"><i class="fas fa-chart-bar"></i> Order Status Summary</h5>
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

        <div class="card rog-card">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-warning"><i class="fas fa-info-circle"></i> Order Management Tips</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Update status promptly</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Confirm orders within 24 hours</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Notify customers of status changes</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Process cancellations quickly</li>
                    <li class="mb-0"><i class="fas fa-check text-success"></i> Monitor delivery confirmations</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.rog-card {
    background: linear-gradient(135deg, #000 0%, #6A0DAD 50%, #1E90FF 100%);
    border: 2px solid #6A0DAD;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(106, 13, 173, 0.5);
}

.rog-card-header {
    background: linear-gradient(90deg, #1E90FF 0%, #6A0DAD 50%, #000 100%);
    border-bottom: 2px solid #1E90FF;
    color: white;
}

.rog-input {
    background: #111;
    border: 2px solid #6A0DAD;
    color: white;
}

.rog-input:focus {
    background: #111;
    border-color: #1E90FF;
    color: white;
    box-shadow: 0 0 10px rgba(30, 144, 255, 0.5);
}

.rog-table {
    background: #000;
    border: 1px solid #6A0DAD;
}

.rog-table th {
    background: linear-gradient(90deg, #1E90FF 0%, #6A0DAD 50%, #000 100%);
    color: white;
    border: 1px solid #6A0DAD;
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

.input-group-sm .form-select {
    border-radius: 0.375rem 0 0 0.375rem;
}

.input-group-sm .btn {
    border-radius: 0 0.375rem 0.375rem 0;
}
</style>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
