<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card rog-card shadow-lg">
                <div class="card-header text-center rog-header">
                    <h3 class="text-warning"><i class="fas fa-user-plus rog-icon"></i> ROG Register</h3>
                    <p class="text-muted">Join the Elite Gamers</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?page=customer/register">
                        <div class="mb-3">
                            <label for="name" class="form-label text-warning">Name</label>
                            <input type="text" class="form-control rog-input" id="name" name="name" required placeholder="Your Gamer Name">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label text-warning">Email</label>
                            <input type="email" class="form-control rog-input" id="email" name="email" required placeholder="gamer@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-warning">Password</label>
                            <input type="password" class="form-control rog-input" id="password" name="password" required placeholder="Create a strong password">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label text-warning">Role</label>
                            <select class="form-select rog-input" id="role" name="role">
                                <option value="customer" selected>Customer</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary rog-btn w-100"><i class="fas fa-rocket"></i> Register</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <p class="text-light">Already have an account? <a href="index.php?page=customer/login" class="text-warning rog-link">Login Here</a></p>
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
