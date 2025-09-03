<?php
/**
 * Checkout login form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.8.0
 */

defined( 'ABSPATH' ) || exit;

if ( is_user_logged_in() || 'no' === get_option( 'woocommerce_enable_checkout_login_reminder' ) ) {
	return;
}
?>
<?php if(pll_current_language() == 'en'){ $info_message  = apply_filters( 'woocommerce_checkout_login_message', esc_html__( 'Returning customer?&nbsp;', 'g5plus-handmade' ) ); } ?>
<?php if(pll_current_language() == 'lt'){ $info_message  = apply_filters( 'woocommerce_checkout_login_message', esc_html__( 'Jau esate užsiregistravę?&nbsp;', 'g5plus-handmade' ) ); } ?>

<?php
$info_message .= ' <a href="#" class="showlogin">' . esc_html__( 'Click here to login', 'g5plus-handmade' ) . '</a>';
//wc_print_notice( $info_message, 'notice' );
?>
<div class="woocommerce-checkout-info">
	<?php echo wp_kses_post($info_message); ?>
</div>
<?php
	woocommerce_login_form(
		array(
			'message'  => esc_html__( 'If you have shopped with us before, please enter your details below. If you are a new customer, please proceed to the Billing &amp; Shipping section.', 'g5plus-handmade' ),
			'redirect' => wc_get_checkout_url(),
			'hidden'   => true
		)
	);
?>
