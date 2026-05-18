<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package E-Commerce_Theme
 */

if ( ! is_active_sidebar( 'product-sidebar' ) ) {
	// Custom premium sidebar layout fallback if no dynamic widgets are registered yet
    ?>
    <aside id="secondary" class="widget-area">
        <!-- Widget: Shopping Cart Summary -->
        <section class="widget widget-cart card glassmorphism p-4 border-0 mb-4 shadow-sm">
            <h5 class="widget-title border-bottom pb-2 mb-3 text-white"><i class="fa-solid fa-bag-shopping text-primary mr-2"></i> Shopping Cart</h5>
            <div class="cart-preview text-center py-4">
                <i class="fa-solid fa-cart-arrow-down text-muted fs-2 mb-2"></i>
                <p class="text-muted mb-0">Your shopping cart is currently empty.</p>
                <a href="#" class="btn btn-primary btn-sm font-weight-bold w-100 mt-3">Start Shopping</a>
            </div>
        </section>

        <!-- Widget: Product Categories -->
        <section class="widget widget-categories card glassmorphism p-4 border-0 mb-4 shadow-sm">
            <h5 class="widget-title border-bottom pb-2 mb-3 text-white"><i class="fa-solid fa-list text-primary mr-2"></i> Categories</h5>
            <ul class="list-unstyled category-list">
                <li class="d-flex justify-content-between mb-2">
                    <a href="#" class="text-muted text-decoration-none hover-white">Smart Gadgets</a>
                    <span class="badge bg-secondary-light text-secondary">12</span>
                </li>
                <li class="d-flex justify-content-between mb-2">
                    <a href="#" class="text-muted text-decoration-none hover-white">Minimalist Desk Slates</a>
                    <span class="badge bg-secondary-light text-secondary">8</span>
                </li>
                <li class="d-flex justify-content-between mb-2">
                    <a href="#" class="text-muted text-decoration-none hover-white">Mechanical Keyboards</a>
                    <span class="badge bg-secondary-light text-secondary">5</span>
                </li>
                <li class="d-flex justify-content-between">
                    <a href="#" class="text-muted text-decoration-none hover-white">Luxury Audio Gear</a>
                    <span class="badge bg-secondary-light text-secondary">9</span>
                </li>
            </ul>
        </section>

        <!-- Widget: Promotion Banner -->
        <section class="widget widget-promo card border-0 p-0 overflow-hidden mb-4 shadow-sm rounded-lg">
            <div class="bg-gradient-primary text-white p-4 text-center">
                <span class="badge bg-white text-primary mb-2 font-weight-bold">Spring Sale</span>
                <h4 class="font-weight-bold">Take 20% Off</h4>
                <p class="fs-7 mb-3 text-white-50">Applies automatically on checkout orders over $200.</p>
                <a href="#" class="btn btn-white text-primary btn-sm font-weight-bold w-100">Unlock Discount</a>
            </div>
        </section>
    </aside><!-- #secondary -->
    <?php
    return;
}

// Otherwise, load active widgets
?>
<aside id="secondary" class="widget-area">
	<?php dynamic_sidebar( 'product-sidebar' ); ?>
</aside><!-- #secondary -->
