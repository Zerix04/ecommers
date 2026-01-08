<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
 <link href="<?php echo ROOT_PATH; ?>/public/css/style.css" rel="stylesheet"> 
<div class="hero-section py-5 text-center">
    <h1 class="display-4 text-blue">ROG Gaming Hub</h1>
    <p class="lead">Ultimate Hardware & Software for Gamers</p>
    <a href="#products" class="btn btn-primary btn-lg"><i class="fas fa-bolt"></i> Explore Now</a>
</div>
<section id="products" class="py-5">
    <div class="container">
        <!-- Hardware Products -->
        <h2 class="text-center mb-4 text-purple">Hardware Products</h2>
        <div class="row">
            <?php while ($row = $hardware_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card h-100 shadow-lg border-0" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); color: white; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                        <div class="card-img-container position-relative overflow-hidden">
                            <img src="<?php echo $row['image'] ?: './assets/images/linux.png' ?>" class="card-img-top" alt="Product" style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                            <div class="card-img-overlay d-flex align-items-center justify-content-center" style="background: rgba(30, 144, 255, 0.8); opacity: 0; transition: opacity 0.3s ease;">
                                <i class="fas fa-eye fa-2x text-white"></i>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title text-blue fw-bold mb-2"><?php echo $row['name']; ?> <i class="fas fa-fire text-purple"></i></h5>
                            <p class="card-text text-light mb-3" style="font-size: 0.9rem;"><?php echo substr($row['description'], 0, 100) . '...'; ?></p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-blue fw-bold fs-5">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></span>
                                    <span class="badge bg-blue text-light">In Stock</span>
                                </div>
                                <form method="POST" action="index.php?page=customer/cart" class="d-inline w-100">
                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                    <div class="input-group mb-2">
                                        <span class="input-group-text bg-blue text-dark">Qty</span>
                                        <input type="number" name="quantity" value="1" min="1" class="form-control">
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-primary w-100 text-dark fw-bold">
                                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                        <style>
                            .product-card:hover {
                                transform: translateY(-10px);
                                box-shadow: 0 15px 35px rgba(30, 144, 255, 0.3) !important;
                            }
                            .product-card:hover .card-img-top {
                                transform: scale(1.05);
                            }
                            .product-card:hover .card-img-overlay {
                                opacity: 1;
                            }
                        </style>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>



        <!-- Software Products -->
        <h2 class="text-center mb-4 text-purple mt-5">Software Products</h2>
        <div class="row">
            <?php while ($row = $software_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card h-100 shadow-lg border-0" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); color: white; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                        <div class="card-img-container position-relative overflow-hidden">
                            <img src="<?php echo $row['image'] ?: './assets/images/linux.png' ?>" class="card-img-top" alt="Product" style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                            <div class="card-img-overlay d-flex align-items-center justify-content-center" style="background: rgba(30, 144, 255, 0.8); opacity: 0; transition: opacity 0.3s ease;">
                                <i class="fas fa-eye fa-2x text-white"></i>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title text-blue fw-bold mb-2"><?php echo $row['name']; ?> <i class="fas fa-code text-purple"></i></h5>
                            <p class="card-text text-light mb-3" style="font-size: 0.9rem;"><?php echo substr($row['description'], 0, 100) . '...'; ?></p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-blue fw-bold fs-5">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></span>
                                    <span class="badge bg-blue text-light">In Stock</span>
                                </div>
                                <form method="POST" action="index.php?page=customer/cart" class="d-inline w-100">
                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                    <div class="input-group mb-2">
                                        <span class="input-group-text bg-blue text-dark">Qty</span>
                                        <input type="number" name="quantity" value="1" min="1" class="form-control">
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-primary w-100 text-dark fw-bold">
                                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                        <style>
                            .product-card:hover {
                                transform: translateY(-10px);
                                box-shadow: 0 15px 35px rgba(30, 144, 255, 0.3) !important;
                            }
                            .product-card:hover .card-img-top {
                                transform: scale(1.05);
                            }
                            .product-card:hover .card-img-overlay {
                                opacity: 1;
                            }
                        </style>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>


    </div>
</section>
<style>
.btn {
    color: white !important;
}
</style>
<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
