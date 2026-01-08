<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4 text-purple"><i class="fas fa-cogs"></i> Manage Products</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card rog-card">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-warning"><i class="fas fa-plus-circle"></i> Add New Product</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?page=admin/manage_products">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label text-warning">Product Name</label>
                                <input type="text" name="name" id="name" class="form-control rog-input" placeholder="e.g., ROG Strix RTX 4090" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label text-warning">Price (IDR)</label>
                                <input type="number" name="price" id="price" class="form-control rog-input" placeholder="15000000" min="0" step="1000" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stock" class="form-label text-warning">Stock Quantity</label>
                                <input type="number" name="stock" id="stock" class="form-control rog-input" placeholder="50" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label text-warning">Category</label>
                                <select name="category_id" id="category_id" class="form-control rog-input" required>
                                    <option value="">Select Category</option>
                                    <option value="1">Hardware</option>
                                    <option value="2">Software</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label text-warning">Image URL</label>
                        <input type="text" name="image" id="image" class="form-control rog-input" value="./assets/images/linux.png" placeholder="Path to product image">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label text-warning">Description</label>
                        <textarea name="description" id="description" class="form-control rog-input" rows="3" placeholder="Detailed product description..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save"></i> Add Product</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card rog-card mb-4">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-warning"><i class="fas fa-chart-bar"></i> Stock Management</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?page=admin/manage_products">
                    <div class="mb-3">
                        <label for="product_id" class="form-label text-warning">Product ID</label>
                        <input type="number" name="product_id" id="product_id" class="form-control rog-input" placeholder="Enter Product ID" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_stock" class="form-label text-warning">New Stock Level</label>
                        <input type="number" name="new_stock" id="new_stock" class="form-control rog-input" placeholder="New quantity" min="0" required>
                    </div>
                    <button type="submit" name="update_stock" class="btn btn-primary w-100"><i class="fas fa-sync-alt"></i> Update Stock</button>
                </form>
            </div>
        </div>

        <div class="card rog-card">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-warning"><i class="fas fa-info-circle"></i> Product Tips</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Use descriptive names</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Set competitive prices</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Keep stock levels updated</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Use high-quality images</li>
                    <li class="mb-0"><i class="fas fa-check text-success"></i> Write detailed descriptions</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card rog-card">
            <div class="card-header rog-card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-warning"><i class="fas fa-list"></i> Product Inventory</h5>
                <span class="badge bg-danger">Total Products: <?php echo $stmt->rowCount(); ?></span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-striped rog-table">
                        <thead class="table-header">
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-tag"></i> Name</th>
                                <th><i class="fas fa-dollar-sign"></i> Price</th>
                                <th><i class="fas fa-boxes"></i> Stock</th>
                                <th><i class="fas fa-tags"></i> Category</th>
                                <th><i class="fas fa-image"></i> Image</th>
                                <th><i class="fas fa-align-left"></i> Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                    <td><span class="text-warning">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></span></td>
                                    <td>
                                        <?php if ($row['stock'] > 10): ?>
                                            <span class="badge bg-success"><?php echo $row['stock']; ?></span>
                                        <?php elseif ($row['stock'] > 0): ?>
                                            <span class="badge bg-warning"><?php echo $row['stock']; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Out of Stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['category_id'] == 1): ?>
                                            <span class="badge bg-primary">Hardware</span>
                                        <?php elseif ($row['category_id'] == 2): ?>
                                            <span class="badge bg-info">Software</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Unknown</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['image']): ?>
                                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product" style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px;">
                                        <?php else: ?>
                                            <i class="fas fa-image text-muted"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($row['description'] ?? '', 0, 50) . (strlen($row['description'] ?? '') > 50 ? '...' : '')); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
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

.rog-input::placeholder {
    color: #888;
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
</style>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
