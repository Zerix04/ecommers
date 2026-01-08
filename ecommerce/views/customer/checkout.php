<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<div class="progress mb-4">
    <div class="progress-bar bg-danger" role="progressbar" style="width: 75%">75% Complete</div>
</div>
<h1 class="text-center mb-4 text-warning"><i class="fas fa-rocket"></i> ROG Checkout</h1>
<form method="POST" action="index.php?page=customer/checkout" class="row g-3">
    <div class="col-md-6">
        <h5 class="text-danger">Payment Method</h5>
        <select name="payment_method" class="form-select" required>
            <option value="bank_transfer">Bank Transfer</option>
            <option value="credit_card">Credit Card</option>
            <option value="e_wallet">E-Wallet</option>
        </select>
        <div class="mt-3">
            <label for="proof" class="form-label text-warning">Upload Proof (if transfer)</label>
            <input type="file" class="form-control" id="proof" name="proof">
        </div>
    </div>
    <div class="col-md-6">
        <h5 class="text-danger">Shipping Method</h5>
        <select name="shipping_method" class="form-select" required>
            <option value="pick_up">Pick Up</option>
            <option value="go_send">Go-Send</option>
            <option value="jne">JNE</option>
            <option value="jnt">JNT</option>
        </select>
        <p class="mt-3 text-warning">Total: Rp <?php echo number_format($total ?? 0, 0, ',', '.'); ?> (with discounts)</p>
    </div>
    <div class="col-12 text-center">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-bolt"></i> Execute Order</button>
    </div>
</form>
<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>