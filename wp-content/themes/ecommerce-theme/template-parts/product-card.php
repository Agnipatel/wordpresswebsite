<?php
/**
 * Template part for displaying product cards inside grids
 *
 * @package E-Commerce_Theme
 */

// Fetch the passed product array from front-page or loop query
$product = get_query_var( 'product_data' );

if ( ! $product ) {
    return;
}
?>
<div class="col-lg-3 col-md-6 product-card-item">
    <div class="product-card card h-100 border-0 glassmorphism p-3 shadow-sm">
        <div class="product-thumbnail-container position-relative mb-3">
            <?php if ( ! empty( $product['badge'] ) ) : ?>
                <span class="card-badge"><?php echo esc_html( $product['badge'] ); ?></span>
            <?php endif; ?>
            <img src="<?php echo esc_url( $product['image'] ); ?>" class="img-fluid w-100 rounded-lg product-card-img" alt="<?php echo esc_attr( $product['title'] ); ?>" style="height: 240px; object-fit: cover;">
        </div>
        <div class="product-info-container d-flex flex-column justify-content-between flex-grow-1">
            <div>
                <span class="badge bg-primary-light text-primary mb-2 text-gradient-primary font-weight-bold fs-8"><?php echo esc_html( $product['category'] ); ?></span>
                <h5 class="text-white font-weight-bold fs-6 mb-2"><?php echo esc_html( $product['title'] ); ?></h5>
            </div>
            <div class="product-action-bar d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-secondary">
                <span class="product-price text-white font-weight-bold fs-5">$<?php echo esc_html( $product['price'] ); ?></span>
                <button class="btn btn-add-to-cart btn-sm px-3 py-2 fs-7 font-weight-bold"><i class="fa-solid fa-bag-shopping"></i> Add</button>
            </div>
        </div>
    </div>
</div>
