<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Home</h2>
        <p class="text-muted mb-0">Welcome to Artisanal Loose Leaf Tea Management System</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow-sm h-100 text-center">
            <div class="card-body p-4">
                <i class="bi bi-box-seam text-primary display-5"></i>
                <h5 class="mt-2 mb-1">Products</h5>
                <p class="text-muted small">Manage products list</p>
                <a href="products.php" class="btn btn-primary btn-sm w-100">Go to Products</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm h-100 text-center">
            <div class="card-body p-4">
                <i class="bi bi-people text-primary display-5"></i>
                <h5 class="mt-2 mb-1">Customers</h5>
                <p class="text-muted small">Manage customer list</p>
                <a href="customers.php" class="btn btn-primary btn-sm w-100">Go to Customers</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm h-100 text-center">
            <div class="card-body p-4">
                <i class="bi bi-person-badge text-primary display-5"></i>
                <h5 class="mt-2 mb-1">Staffs</h5>
                <p class="text-muted small">Manage staff list</p>
                <a href="staffs.php" class="btn btn-primary btn-sm w-100">Go to Staffs</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm h-100 text-center">
            <div class="card-body p-4">
                <i class="bi bi-cart-check text-primary display-5"></i>
                <h5 class="mt-2 mb-1">Orders</h5>
                <p class="text-muted small">Manage order list</p>
                <a href="orders.php" class="btn btn-primary btn-sm w-100">Go to Orders</a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>