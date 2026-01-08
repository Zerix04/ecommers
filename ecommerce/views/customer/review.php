<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<h1 class="text-center mb-4 text-warning"><i class="fas fa-star"></i> Submit Review</h1>

<?php if (isset($_GET['order_id'])): ?>
    <?php
    // Get order details and products
    $order_id = $_GET['order_id'];
    $order_stmt = $order->readOne();
    $order_data = $order_stmt->fetch(PDO::FETCH_ASSOC);

    // For now, we'll assume the order contains products - in a real implementation,
    // you'd need an order_items table to get the actual products in the order
    // For this demo, we'll show a simple form
    ?>
    <div class="alert alert-info">
        <strong>Order #<?php echo str_pad($order_id, 4, '0', STR_PAD_LEFT); ?></strong> - Reviewing your purchase
    </div>
<?php endif; ?>

<form method="POST" action="index.php?page=customer/review" class="card p-4 shadow">
    <?php if (isset($_GET['order_id'])): ?>
        <input type="hidden" name="order_id" value="<?php echo $_GET['order_id']; ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label for="product_id" class="form-label text-warning">Select Product</label>
        <select class="form-control" id="product_id" name="product_id" required>
            <option value="">Choose a product...</option>
            <?php
            $products_stmt = $product->readAll();
            while ($prod = $products_stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="' . $prod['id'] . '">' . htmlspecialchars($prod['name']) . ' (ID: ' . $prod['id'] . ')</option>';
            }
            ?>
        </select>
        <small class="form-text text-muted">Select the product you want to review</small>
    </div>
    <div class="mb-3">
        <label for="rating" class="form-label text-warning">Rating (1-5)</label>
        <div class="rating-stars">
            <input type="radio" name="rating" value="1" id="star1"><label for="star1">★</label>
            <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
            <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
            <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
            <input type="radio" name="rating" value="5" id="star5"><label for="star5">★</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="comment" class="form-label text-warning">Comment</label>
        <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Share your experience with this product..."></textarea>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Review</button>
    <a href="index.php?page=customer/orders" class="btn btn-secondary ms-2"><i class="fas fa-arrow-left"></i> Back to Orders</a>
</form>
<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
