<?php
/**
 * Register Custom Post Types for E-Commerce features
 *
 * @package E-Commerce_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Register Custom Store Banners Post Type
 */
function ect_register_custom_store_banners() {
	$labels = array(
		'name'               => _x( 'Store Banners', 'post type general name', 'ecommerce-theme' ),
		'singular_name'      => _x( 'Store Banner', 'post type singular name', 'ecommerce-theme' ),
		'menu_name'          => _x( 'Store Banners', 'admin menu', 'ecommerce-theme' ),
		'name_admin_bar'     => _x( 'Store Banner', 'add new on admin bar', 'ecommerce-theme' ),
		'add_new'            => _x( 'Add New', 'banner', 'ecommerce-theme' ),
		'add_new_item'       => __( 'Add New Store Banner', 'ecommerce-theme' ),
		'new_item'           => __( 'New Store Banner', 'ecommerce-theme' ),
		'edit_item'          => __( 'Edit Store Banner', 'ecommerce-theme' ),
		'view_item'          => __( 'View Store Banner', 'ecommerce-theme' ),
		'all_items'          => __( 'All Store Banners', 'ecommerce-theme' ),
		'search_items'       => __( 'Search Store Banners', 'ecommerce-theme' ),
		'parent_item_colon'  => __( 'Parent Store Banners:', 'ecommerce-theme' ),
		'not_found'          => __( 'No banners found.', 'ecommerce-theme' ),
		'not_found_in_trash' => __( 'No banners found in Trash.', 'ecommerce-theme' )
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'store-banner' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-images-alt2',
		'supports'           => array( 'title', 'thumbnail', 'excerpt' ),
		'show_in_rest'       => true
	);

	register_post_type( 'store_banner', $args );
}
add_action( 'init', 'ect_register_custom_store_banners' );
