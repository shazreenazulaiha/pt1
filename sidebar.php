<div id="mySidebar"
     class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">

    <div class="p-3">

        <!-- Company Name -->
        <a href="home.php" class="navbar-brand text-white text-decoration-none">
            <h5 class="fw-bold mb-3">Artisanal Loose Leaf Tea</h5>
        </a>

        <hr>

        <!-- Navigation Menu -->
        <ul class="nav flex-column mt-3">

            <li class="nav-item mb-2">
                <a href="home.php" class="nav-link text-white">
                    <i class="bi bi-house-fill me-2"></i>Home
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="products.php" class="nav-link text-white">
                    <i class="bi bi-box-seam-fill me-2"></i>Products
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="customers.php" class="nav-link text-white">
                    <i class="bi bi-people-fill me-2"></i>Customers
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="staffs.php" class="nav-link text-white">
                    <i class="bi bi-person-badge-fill me-2"></i>Staffs
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="orders.php" class="nav-link text-white">
                    <i class="bi bi-cart-fill me-2"></i>Orders
                </a>
            </li>

        </ul>

        <hr class="mt-3">

        <!-- User Profile -->
        <div class="dropdown mt-3">

            <a href="#"
               class="user-profile dropdown-toggle"
               data-bs-toggle="dropdown"
               aria-expanded="false">

                <span class="user-icon">
                    <i class="bi bi-person-fill"></i>
                </span>

                <div class="user-info">
                    <strong>User</strong>
                    <small>user@email.com</small>
                </div>

            </a>

            <ul class="dropdown-menu shadow">
                <li>
                    <a class="dropdown-item" href="logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </a>
                </li>
            </ul>

        </div>

    </div>
</div>

<style>
    /* Sidebar */
    #mySidebar {
        width: 264px;
        min-height: 100vh;
        background-color: #212529 !important;
        flex-shrink: 0;
    }

    /* Company Name */
    #mySidebar .navbar-brand h5 {
        font-size: 16px;
    }

    /* Navigation */
    #mySidebar .nav-link {
        color: white;
        font-size: 14px;
        padding: 9px 12px;
        border-radius: 5px;
    }

    #mySidebar .nav-link:hover {
        background-color: #343a40;
        color: white;
    }

    /* Divider */
    #mySidebar hr {
        border-color: #6c757d;
        opacity: 0.5;
    }

    /* User Profile */
    #mySidebar .user-profile {
        display: flex;
        align-items: center;
        width: 100%;
        color: white;
        text-decoration: none;
        background: transparent;
        border: none;
        padding: 0;
    }

    /* User Icon */
    #mySidebar .user-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 50%;
        background-color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-right: 10px;
    }

    /* User Details */
    #mySidebar .user-info {
        display: flex;
        flex-direction: column;
        line-height: 1.4;
    }

    #mySidebar .user-info strong {
        font-size: 13px;
    }

    #mySidebar .user-info small {
        font-size: 11px;
        color: #adb5bd;
    }

    /* Dropdown Arrow */
    #mySidebar .user-profile::after {
        margin-left: auto;
        margin-right: 70px;
        font-size: 12px;
    }

    /* Logout Menu */
    #mySidebar .dropdown-menu {
        width: 100%;
        border-radius: 5px;
    }
</style>