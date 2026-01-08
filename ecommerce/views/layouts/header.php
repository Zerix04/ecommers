<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROG E-Commerce - Ultimate Gaming Hardware & Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="<?php echo ROOT_PATH; ?>/public/css/style.css" rel="stylesheet"> <!-- Path absolut -->
    <style>
        /* Inline style sementara untuk memaksa tema Blue-Purple-Black jika CSS tidak load */
        body { background: linear-gradient(135deg, #000 0%, #111 100%) !important; color: #fff !important; }
        .navbar { background: linear-gradient(90deg, #000 0%, #6A0DAD 50%, #1E90FF 100%) !important; border-bottom: 3px solid #6A0DAD !important; box-shadow: 0 0 20px rgba(106, 13, 173, 0.5) !important; }
        .navbar-brand, .nav-link { color: #1E90FF !important; }
        .card { background: linear-gradient(135deg, #222 0%, #333 100%) !important; border: 2px solid #6A0DAD !important; color: #fff !important; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark rog-navbar" style="background: linear-gradient(90deg, #1E90FF 0%, #6A0DAD 50%, #000 100%) !important; color: #1E90FF !important;">
    <div class="container">
        <a class="navbar-brand fw-bold rog-brand" href="index.php?page=customer/products">
           
            <span class="rog-text">ROG E-Commerce</span>
        </a>
        <button class="navbar-toggler rog-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto rog-nav">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=admin/manage_products"><i class="fas fa-cogs rog-icon"></i> Manage Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=admin/manage_categories"><i class="fas fa-tags rog-icon"></i> Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=admin/manage_orders"><i class="fas fa-list rog-icon"></i> Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=admin/reports"><i class="fas fa-chart-bar rog-icon"></i> Reports</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=customer/products"><i class="fas fa-gamepad rog-icon"></i> Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=customer/cart"><i class="fas fa-shopping-cart rog-icon"></i> Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=customer/orders"><i class="fas fa-list rog-icon"></i> Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=customer/support"><i class="fas fa-headset rog-icon"></i> Support</a>
                <?php endif; ?>
            </ul>

             
            <ul class="navbar-nav rog-nav">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'customer'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle rog-link rog-dropdown" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-ninja rog-icon"></i> <?php echo $_SESSION['username'] ?? 'Gamer'; ?> <i class="fas fa-chevron-down rog-chevron"></i>
                        </a>
                        <ul class="dropdown-menu rog-dropdown-menu">
                            <li><a class="dropdown-item rog-dropdown-item" href="index.php?page=customer/review"><i class="fas fa-star rog-icon"></i> Review</a></li>
                            <li><hr class="dropdown-divider rog-divider"></li>
                            <li><a class="dropdown-item rog-dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt rog-icon"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php elseif (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=customer/login"><i class="fas fa-sign-in-alt rog-icon"></i> Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rog-link" href="index.php?page=customer/register"><i class="fas fa-user-plus rog-icon"></i> Register</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav rog-nav">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle rog-link rog-dropdown" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-ninja rog-icon"></i> <?php echo $_SESSION['username'] ?? 'admin'; ?> <i class="fas fa-chevron-down rog-chevron"></i>
                        </a>
                        <ul class="dropdown-menu rog-dropdown-menu">
                           
                            <li><hr class="dropdown-divider rog-divider"></li>
                            <li><a class="dropdown-item rog-dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt rog-icon"></i> Logout</a></li>
                        </ul>
                    </li>
                
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-4">