<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4 text-purple"><i class="fas fa-tags"></i> Manage Categories</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card rog-card">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-warning"><i class="fas fa-plus-circle"></i> Add New Category</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?page=admin/manage_categories">
                    <div class="mb-3">
                        <label for="name" class="form-label text-warning">Category Name</label>
                        <input type="text" name="name" id="name" class="form-control rog-input" placeholder="e.g., Hardware, Software" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label text-warning">Description</label>
                        <textarea name="description" id="description" class="form-control rog-input" rows="3" placeholder="Describe the category..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save"></i> Add Category</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card rog-card">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-warning"><i class="fas fa-info-circle"></i> Category Guidelines</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Use clear, descriptive names</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Keep descriptions concise</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Categories help organize products</li>
                    <li class="mb-0"><i class="fas fa-check text-success"></i> Examples: Hardware, Software, Accessories</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card rog-card">
            <div class="card-header rog-card-header">
                <h5 class="mb-0 text-warning"><i class="fas fa-list"></i> Existing Categories</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-striped rog-table">
                        <thead class="table-header">
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-tag"></i> Name</th>
                                <th><i class="fas fa-align-left"></i> Description</th>
                                <th><i class="fas fa-calendar"></i> Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><span class="badge bg-danger"><?php echo htmlspecialchars($row['name']); ?></span></td>
                                    <td><?php echo htmlspecialchars($row['description'] ?? 'No description'); ?></td>
                                    <td><?php echo isset($row['created_at']) ? date('M d, Y', strtotime($row['created_at'])) : 'N/A'; ?></td>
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

.btn {
    color: white !important;
}
</style>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
