<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package E-Commerce_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
    </div><!-- #content -->

    <footer id="colophon" class="site-footer bg-dark text-light pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row">
                <!-- Col 1: Store Bio -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase text-gradient-primary mb-3">AgniMart Luxury Store</h5>
                    <p class="text-muted">A premium, glassmorphic shopping experience. Crafting minimal, timeless accessories and lifestyle products since 2026.</p>
                    <div class="social-links d-flex gap-3 fs-5 mt-3">
                        <a href="#" class="text-muted"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-muted"><i class="fa-brands fa-pinterest"></i></a>
                        <a href="#" class="text-muted"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>

                <!-- Col 2: Navigation Links -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3">Quick Navigation</h5>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer-menu',
                            'menu_class'     => 'list-unstyled footer-links',
                            'fallback_cb'    => 'ect_footer_menu_fallback',
                        )
                    );
                    ?>
                </div>

                <!-- Col 3: Safe Payments & Contact -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-uppercase mb-3">Secure Payments</h5>
                    <p class="text-muted"><i class="fa-solid fa-envelope"></i> contact@agnipatel.com<br><i class="fa-solid fa-phone"></i> +1 (555) 019-2834</p>
                    <div class="payment-gateways d-flex gap-3 fs-3 text-muted mt-3">
                        <i class="fa-brands fa-cc-visa"></i>
                        <i class="fa-brands fa-cc-mastercard"></i>
                        <i class="fa-brands fa-cc-stripe"></i>
                        <i class="fa-brands fa-cc-apple-pay"></i>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-muted fs-7">
                <p class="mb-0">&copy; <?php echo date( 'Y' ); ?> AgniMart. Built with WordPress & WooCommerce. All rights reserved.</p>
                <p class="mb-0">Designed by <a href="https://agnipatel.com/" class="text-muted text-decoration-none"><strong>Agni Patel</strong></a></p>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php
// Fallback function for footer menu if none is registered
if ( ! function_exists( 'ect_footer_menu_fallback' ) ) {
    function ect_footer_menu_fallback() {
        echo '<ul class="list-unstyled footer-links">
            <li><a href="#" class="text-muted text-decoration-none">Search Products</a></li>
            <li><a href="#" class="text-muted text-decoration-none">Shopping Cart</a></li>
            <li><a href="#" class="text-muted text-decoration-none">Checkout Details</a></li>
            <li><a href="#" class="text-muted text-decoration-none">My Account Dashboard</a></li>
        </ul>';
    }
}
?>

<?php wp_footer(); ?>
</body>
</html>
