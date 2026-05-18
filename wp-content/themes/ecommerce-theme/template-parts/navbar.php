<?php
/**
 * Template part for displaying the storefront navigation bar
 *
 * @package E-Commerce_Theme
 */
?>
<nav class="custom-navbar navbar navbar-expand-lg navbar-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Brand Logo -->
        <a class="navbar-brand-custom text-gradient-primary font-weight-bold" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <i class="fa-solid fa-gem me-2"></i> AgniMart
        </a>

        <!-- Main Nav Menu -->
        <div class="collapse navbar-collapse d-none d-lg-flex justify-content-center" id="navbarNav">
            <ul class="navbar-nav gap-2">
                <li class="nav-item">
                    <a class="nav-link-custom active" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="#">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="#">Collections</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="#">Journal</a>
                </li>
            </ul>
        </div>

        <!-- Search Bar & Cart Actions -->
        <div class="d-flex align-items-center gap-3">
            <form role="search" method="get" class="search-form d-none d-md-block position-relative" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="search" class="form-control glass-input fs-7 py-2 pe-5 rounded-pill" placeholder="Search product card..." value="<?php echo get_search_query(); ?>" name="s" style="width: 220px;" />
                <button type="submit" class="btn text-muted position-absolute end-0 top-50 translate-middle-y border-0 pe-3"><i class="fa-solid fa-magnifying-glass fs-7"></i></button>
            </form>

            <a href="#" class="nav-action-btn position-relative text-white border border-secondary bg-glass p-2.5 rounded-circle d-flex align-items-center justify-content-center text-decoration-none" style="width: 42px; height: 42px;">
                <i class="fa-solid fa-bag-shopping fs-6"></i>
                <span class="cart-count-badge badge bg-primary position-absolute rounded-pill fs-9 font-weight-bold" style="top: -5px; right: -5px; display: none;">0</span>
            </a>
            
            <a href="<?php echo esc_url( home_url( '/wp-admin/' ) ); ?>" class="btn btn-secondary-light btn-sm font-weight-bold d-flex align-items-center gap-2 px-3 py-2 rounded-xl">
                <i class="fa-solid fa-user-lock"></i> Admin
            </a>
        </div>
    </div>
</nav>
