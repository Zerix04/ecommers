<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card rog-card shadow-lg">
                <div class="card-header text-center rog-header">
                    <h3 class="text-blue"><i class="fas fa-sign-in-alt rog-icon"></i> ROG Login</h3>
                    <p class="text-muted">Enter the Gaming Arena</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?page=customer/login">
                        <div class="mb-3">
                            <label for="email" class="form-label text-blue">Email</label>
                            <input type="email" class="form-control rog-input" id="email" name="email" required placeholder="gamer@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-blue">Password</label>
                            <input type="password" class="form-control rog-input" id="password" name="password" required placeholder="Your secret code">
                        </div>
                        <button type="submit" class="btn btn-primary rog-btn w-100"><i class="fas fa-bolt"></i> Login</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <p class="text-light">Don't have an account? <a href="index.php?page=customer/register" class="text-blue rog-link">Register Now</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.btn {
    color: white !important;
}
</style>
<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
