<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<h1 class="text-center mb-4 text-light"><i class="fas fa-shopping-cart"></i> Gaming Cart</h1>
<?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle"></i> Your cart is empty. Time to gear up!
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <?php $total = 0;
                    foreach ($_SESSION['cart'] as $key => $item): $total += $item['price'] * $item['quantity']; ?>
                        <div class="d-flex align-items-center mb-3 border-bottom pb-3 border-warning">
                            <div class="me-3" style="width: 100px; height: 100px; flex-shrink: 0;">
                                <img src="<?php echo isset($item['image']) && $item['image'] ? $item['image'] : './assets/images/linux.png'; ?>" alt="Product" style="width: 100%; height: 100%; object-fit: cover; max-width: 100px; max-height: 100px;">
                            </div>
                            <div class="flex-grow-1">
                                <h5><?php echo isset($item['name']) ? $item['name'] : 'Product ID: ' . $item['product_id']; ?> <i class="fas fa-cogs text-blue"></i></h5>
                                <p>Quantity:
                                    <span class="mx-2"><?php echo $item['quantity']; ?></span>
                                </p>
                                <p>Price: Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
                            </div>
                            <a href="index.php?page=customer/cart&remove=<?php echo $key; ?>" onclick="return confirm('Remove item <?php echo $key; ?>?')" class="btn btn-danger"><i class="fas fa-trash"></i>Remove</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="text-blue">Summary</h5>
                    <p>Total: <span id="total-price" class="text-danger">Rp <?php echo number_format($total, 0, ',', '.'); ?></span></p>
                    <a href="index.php?page=customer/checkout" class="btn btn-success w-100"><i class="fas fa-rocket"></i> Checkout</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>