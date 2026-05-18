<?php
/**
 * Declare Support for Third-Party features like WooCommerce
 *
 * @package E-Commerce_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Declare Theme WooCommerce Support
 */
function ect_woocommerce_support() {
	add_theme_support( 'woocommerce' );
	
	// Add support for WooCommerce galleries features
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Declare Gutenberg Block alignment support
	add_theme_support( 'align-wide' );

	// Declare custom editor color palette matching the luxury storefront dark design
	add_theme_support( 'editor-color-palette', array(
		array(
			'name'  => esc_html__( 'Accent Indigo', 'ecommerce-theme' ),
			'slug'  => 'accent-indigo',
			'color' => '#6366f1',
		),
		array(
			'name'  => esc_html__( 'Text Primary', 'ecommerce-theme' ),
			'slug'  => 'text-primary',
			'color' => '#f8fafc',
		),
		array(
			'name'  => esc_html__( 'Dark BG', 'ecommerce-theme' ),
			'slug'  => 'dark-bg',
			'color' => '#090d16',
		),
	) );
}
add_action( 'after_setup_theme', 'ect_woocommerce_support' );
