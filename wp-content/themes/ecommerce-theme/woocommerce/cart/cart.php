<?php
/**
 * Cart Template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>

<div class="woocommerce-cart-container card glassmorphism p-5 border-0 shadow-sm text-light mb-4">
    <h3 class="font-weight-bold text-white mb-4"><i class="fa-solid fa-cart-shopping text-primary mr-2"></i> Review Your Basket</h3>
    <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
        <?php do_action( 'woocommerce_before_cart_table' ); ?>
        <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents table table-dark table-striped border-0">
            <thead>
                <tr>
                    <th class="product-remove border-0">&nbsp;</th>
                    <th class="product-thumbnail border-0">&nbsp;</th>
                    <th class="product-name border-0"><?php esc_html_e( 'Product', 'woocommerce' ); ?></th>
                    <th class="product-price border-0"><?php esc_html_e( 'Price', 'woocommerce' ); ?></th>
                    <th class="product-quantity border-0"><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></th>
                    <th class="product-subtotal border-0"><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <!-- WooCommerce Standard Loop Hook -->
                <tr>
                    <td colspan="6" class="actions border-0 text-right py-4">
                        <button type="submit" class="button btn btn-secondary-light font-weight-bold" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>"><?php esc_html_e( 'Update cart', 'woocommerce' ); ?></button>
                        <?php do_action( 'woocommerce_cart_actions' ); ?>
                    </td>
                </tr>
            </tbody>
        </table>
        <?php do_action( 'woocommerce_after_cart_table' ); ?>
    </form>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
