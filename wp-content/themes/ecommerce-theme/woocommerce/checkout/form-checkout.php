<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, exit
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout row" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
    <div class="col-lg-7">
        <div class="card glassmorphism p-5 border-0 shadow-sm text-light mb-4">
            <h3 class="font-weight-bold text-white mb-4"><i class="fa-solid fa-address-card text-primary mr-2"></i> Shipping Information</h3>
            <?php if ( $checkout->get_checkout_fields() ) : ?>
                <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
                <div id="customer_details">
                    <?php do_action( 'woocommerce_checkout_billing' ); ?>
                    <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                </div>
                <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card glassmorphism p-5 border-0 shadow-sm text-light mb-4 position-sticky" style="top: 2rem;">
            <h3 class="font-weight-bold text-white mb-4"><i class="fa-solid fa-receipt text-primary mr-2"></i> Order Summary</h3>
            
            <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
            <h5 id="order_review_heading" class="border-bottom pb-2 mb-3"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h5>
            <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
            
            <div id="order_review" class="woocommerce-checkout-review-order">
                <?php do_action( 'woocommerce_checkout_order_review' ); ?>
            </div>
            
            <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
        </div>
    </div>
</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
