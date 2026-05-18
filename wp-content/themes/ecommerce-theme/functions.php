<?php
/**
 * E-Commerce Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package E-Commerce_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Define Theme Constants
 */
define( 'ECT_VERSION', '1.0.0' );
define( 'ECT_THEME_DIR', get_template_directory() );
define( 'ECT_THEME_URI', get_template_directory_uri() );

/**
 * Setup Core Theme Supports & Capabilities
 */
function ect_theme_setup() {
    // Add default posts RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails (featured images) on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Set custom thumbnail sizes for e-commerce product grids
    add_image_size( 'ect-product-grid', 350, 450, true );
    add_image_size( 'ect-product-large', 600, 800, false );

    // Register Navigation Menus
    register_nav_menus(
        array(
            'primary-menu' => esc_html__( 'Primary Store Header Menu', 'ecommerce-theme' ),
            'footer-menu'  => esc_html__( 'Footer Navigation Menu', 'ecommerce-theme' ),
        )
    );

    // Switch default core markup for search form, comment form, and comments to output valid HTML5.
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Add theme support for selective refresh for widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for core custom logo.
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 80,
            'width'       => 200,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
}
add_action( 'after_setup_theme', 'ect_theme_setup' );

/**
 * Register Widget Area (Sidebar)
 */
function ect_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__( 'Product Filter Sidebar', 'ecommerce-theme' ),
            'id'            => 'product-sidebar',
            'description'   => esc_html__( 'Add widgets here to display product categories and checkout filters.', 'ecommerce-theme' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s card shadow-sm mb-4">',
            'after_widget'  => '</section>',
            'before_title'  => '<h5 class="widget-title border-bottom pb-2 mb-3">',
            'after_title'   => '</h5>',
        )
    );
}
add_action( 'widgets_init', 'ect_widgets_init' );

/**
 * Modular Theme Files Inclusions (Inc/ Folder)
 */
require_once ECT_THEME_DIR . '/inc/enqueue.php';
require_once ECT_THEME_DIR . '/inc/theme-support.php';
require_once ECT_THEME_DIR . '/inc/custom-post-type.php';
