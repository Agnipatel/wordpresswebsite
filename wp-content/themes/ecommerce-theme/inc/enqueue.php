<?php
/**
 * Under the hood enqueues for styles and scripts
 *
 * @package E-Commerce_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue scripts and styles.
 */
function ect_scripts() {
	// Register and Enqueue bootstrap for responsive grid and utilities
	wp_enqueue_style( 'bootstrap-grid', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css', array(), '5.3.0' );

	// Enqueue Theme style.css catalog stylesheet
	wp_enqueue_style( 'ect-style', get_stylesheet_uri(), array( 'bootstrap-grid' ), ECT_VERSION );

	// Enqueue main storefront CSS details
	wp_enqueue_style( 'ect-assets-style', get_template_directory_uri() . '/assets/css/style.css', array( 'ect-style' ), ECT_VERSION );

	// Enqueue Main Client interactive scripts
	wp_enqueue_script( 'ect-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), ECT_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ect_scripts' );
