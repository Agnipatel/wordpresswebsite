<?php
/**
 * My Account Dashboard
 *
 * Shows the first page on the my account area.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/dashboard.php.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$allowed_html = array(
	'a' => array(
		'href' => array(),
	),
);
?>

<div class="my-account-dashboard text-light p-4">
    <div class="row align-items-center mb-5">
        <div class="col-md-2 text-center text-md-left mb-3 mb-md-0">
            <img src="https://secure.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=96&d=mm&r=g" alt="Avatar" class="img-fluid rounded-circle border border-secondary shadow-sm">
        </div>
        <div class="col-md-10">
            <h2 class="font-weight-bold text-white mb-1">
                <?php
                /* translators: 1: user display name */
                printf( esc_html__( 'Howdy, %1$s!', 'woocommerce' ), '<strong>' . esc_html( $current_user->display_name ) . '</strong>' );
                ?>
            </h2>
            <p class="text-muted mb-0">Manage billing options, update shipping profiles, and view recent order status reports below.</p>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="card glassmorphism p-4 border-0 h-100 shadow-sm text-center">
                <i class="fa-solid fa-clock-rotate-left text-primary fs-2 mb-3"></i>
                <h5 class="text-white">Recent Orders</h5>
                <p class="text-muted fs-7">Fulfillment tracking, invoice retrieval, and reordering options.</p>
                <a href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>" class="btn btn-secondary-light btn-sm font-weight-bold mt-2">View Orders</a>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card glassmorphism p-4 border-0 h-100 shadow-sm text-center">
                <i class="fa-solid fa-location-dot text-primary fs-2 mb-3"></i>
                <h5 class="text-white">Shipping & Billing</h5>
                <p class="text-muted fs-7">Manage your primary checkout delivery destinations and payment details.</p>
                <a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>" class="btn btn-secondary-light btn-sm font-weight-bold mt-2">Manage Addresses</a>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card glassmorphism p-4 border-0 h-100 shadow-sm text-center">
                <i class="fa-solid fa-user-gear text-primary fs-2 mb-3"></i>
                <h5 class="text-white">Account Details</h5>
                <p class="text-muted fs-7">Modify security passwords, update logins, and email preferences.</p>
                <a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account' ) ); ?>" class="btn btn-secondary-light btn-sm font-weight-bold mt-2">Edit Account</a>
            </div>
        </div>
    </div>
</div>
