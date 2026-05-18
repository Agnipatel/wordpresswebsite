<?php
/**
 * The front page template file
 *
 * If the user has selected a static page for their homepage, this is what will
 * appear.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package E-Commerce_Theme
 */

get_header();
?>

<!-- Slide-in Hero Banner Template Part -->
<?php get_template_part( 'template-parts/hero' ); ?>

<!-- Store Brand Trust Badges -->
<section class="store-features py-5">
    <div class="row text-center g-4">
        <div class="col-md-3">
            <div class="feature-card card h-100 p-4 border-0 shadow-sm glassmorphism">
                <i class="fa-solid fa-truck-fast text-primary fs-2 mb-3"></i>
                <h5>Free Secure Shipping</h5>
                <p class="text-muted fs-7 mb-0">Complimentary priority delivery on orders exceeding $150.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-card card h-100 p-4 border-0 shadow-sm glassmorphism">
                <i class="fa-solid fa-rotate text-primary fs-2 mb-3"></i>
                <h5>30-Day Returns</h5>
                <p class="text-muted fs-7 mb-0">Hassle-free returned products with prepaid shipping labels.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-card card h-100 p-4 border-0 shadow-sm glassmorphism">
                <i class="fa-solid fa-shield-halved text-primary fs-2 mb-3"></i>
                <h5>Premium Guarantee</h5>
                <p class="text-muted fs-7 mb-0">A 2-year warranty on our entire range of tech and lifestyle gear.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-card card h-100 p-4 border-0 shadow-sm glassmorphism">
                <i class="fa-solid fa-headset text-primary fs-2 mb-3"></i>
                <h5>Dedicated Support</h5>
                <p class="text-muted fs-7 mb-0">24/7 client care assistance from our concierge support experts.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-products py-5">
    <div class="section-header d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="badge bg-primary-light text-primary mb-2">Exclusive Releases</span>
            <h2 class="mb-0 font-weight-bold">Trending Products</h2>
        </div>
        <a href="#" class="text-primary text-decoration-none font-weight-bold fs-7">Browse All Products <i class="fa-solid fa-chevron-right ms-1"></i></a>
    </div>

    <div class="row g-4">
        <?php
        // WordPress Products Loop simulation
        $mock_products = array(
            array(
                'id' => 1,
                'title' => 'High-Fidelity Noise Cancelling Headphones',
                'price' => '299.00',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=400&q=80',
                'category' => 'Audio',
                'badge' => 'Hot Seller'
            ),
            array(
                'id' => 2,
                'title' => 'Wireless Compact Mechanical Keyboard',
                'price' => '145.00',
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=400&q=80',
                'category' => 'Keyboards',
                'badge' => 'New'
            ),
            array(
                'id' => 3,
                'title' => 'Solid Walnut Desktop Monitor Riser',
                'price' => '89.00',
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=400&q=80',
                'category' => 'Desk Setup',
                'badge' => 'Restocked'
            ),
            array(
                'id' => 4,
                'title' => 'Minimalist Inductive Wireless Charging Slate',
                'price' => '65.00',
                'image' => 'https://images.unsplash.com/photo-1622445262465-2481c4574875?auto=format&fit=crop&w=400&q=80',
                'category' => 'Power',
                'badge' => ''
            )
        );

        foreach ( $mock_products as $product ) {
            set_query_var( 'product_data', $product );
            get_template_part( 'template-parts/product-card' );
        }
        ?>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-subscription py-5 my-5 card border-0 text-center glassmorphism position-relative overflow-hidden">
    <div class="card-body p-5">
        <div class="glow-sphere left-glow"></div>
        <div class="glow-sphere right-glow"></div>
        <span class="badge bg-secondary-light text-secondary mb-3">Newsletter Join</span>
        <h2 class="font-weight-bold text-white mb-2">Elevate Your Lifestyle</h2>
        <p class="text-muted mx-auto max-width-600 mb-4">Subscribe to receive exclusive preview notifications, limited edition collection drops, and refined design updates direct to your inbox.</p>
        <form class="d-flex justify-content-center gap-2 max-width-500 mx-auto">
            <input type="email" class="form-control glass-input" placeholder="Your Email Address" required>
            <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold">Subscribe</button>
        </form>
    </div>
</section>

<?php
get_footer();
