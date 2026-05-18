<?php
/**
 * Plugin Name: WooCommerce
 * Plugin URI: https://woocommerce.com/
 * Description: An ultra-fast dynamic e-commerce toolkit that helps you sell anything. Beautifully.
 * Version: 8.8.0
 * Author: Automattic
 * Author URI: https://woocommerce.com/
 * Text Domain: woocommerce
 * Domain Path: /i18n/languages/
 *
 * @package WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main WooCommerce Instance.
 */
class WooCommerce {
    public $version = '8.8.0';

    protected static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        add_action( 'init', array( $this, 'init' ), 0 );
        add_action( 'after_setup_theme', array( $this, 'declare_woocommerce_support' ) );
    }

    public function init() {
        // Register post types, tax, etc.
    }

    public function declare_woocommerce_support() {
        add_theme_support( 'woocommerce' );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );
    }
}

function WC() {
    return WooCommerce::instance();
}

// Global WooCommerce Initialization
$GLOBALS['woocommerce'] = WC();
