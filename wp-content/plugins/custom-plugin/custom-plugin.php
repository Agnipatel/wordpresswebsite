<?php
/**
 * Plugin Name: AgniMart Custom Helper Plugin
 * Plugin URI: https://agnipatel.com/custom-plugin
 * Description: Registers custom post metadata, dynamic storefront badges, and performance utilities for the AgniMart Custom Theme.
 * Version: 1.0.0
 * Author: Agni Patel
 * Author URI: https://agnipatel.com/
 * Text Domain: custom-plugin
 *
 * @package AgniMartCustomHelper
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Register Custom Meta Box for WooCommerce Products
 */
function agnimart_register_product_custom_fields() {
    add_meta_box(
        'agnimart_product_badge',
        __( 'Product Promo Badge', 'custom-plugin' ),
        'agnimart_product_badge_callback',
        'product',
        'side',
        'high'
    );
}
add_action( 'add_meta_boxes', 'agnimart_register_product_custom_fields' );

function agnimart_product_badge_callback( $post ) {
    // Output custom form inputs
    echo '<p><label for="agnimart_promo_label">Promo Badge Text:</label></p>';
    echo '<input type="text" id="agnimart_promo_label" name="agnimart_promo_label" value="" size="25" />';
}
