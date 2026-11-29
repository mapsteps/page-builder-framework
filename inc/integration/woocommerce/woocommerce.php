<?php
/**
 * WooCommerce integration.
 *
 * @package Page Builder Framework
 * @subpackage Integration/WooCommerce
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * Change inline styles location.
 *
 * @param string $location The stylesheet handle.
 *
 * @return string The updated stylesheet handle.
 */
function wpbf_woo_change_inline_style_location( $location ) {

	// Don't change location if WooCommerce scripts are removed.
	if ( ! apply_filters( 'wpbf_woocommerce_scripts', true ) ) {
		return $location;
	}

	return wpbf_is_premium() ? 'wpbf-premium-woocommerce' : 'wpbf-woocommerce';

}
add_filter( 'wpbf_add_inline_style', 'wpbf_woo_change_inline_style_location' );

/**
 * WooCommerce theme setup.
 */
function wpbf_woo_theme_setup() {

	add_theme_support( 'woocommerce', array(
		'gallery_thumbnail_image_width' => 300,
		'single_image_width'            => 800,
	) );

	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'wc-product-gallery-lightbox' );

}
add_action( 'after_setup_theme', 'wpbf_woo_theme_setup' );

/**
 * Register the theme's WooCommerce stylesheet early.
 *
 * Without Premium the Customizer CSS is attached to it (see wpbf_woo_change_inline_style_location()) at priority 11,
 * before wpbf_woo_scripts() runs. An inline style for a handle that isn't registered yet is silently dropped.
 */
function wpbf_woo_register_style() {

	if ( ! apply_filters( 'wpbf_woocommerce_scripts', true ) ) {
		return;
	}

	wp_register_style( 'wpbf-woocommerce', get_template_directory_uri() . '/css/min/woocommerce-min.css', array(), WPBF_VERSION );

}
add_action( 'wp_enqueue_scripts', 'wpbf_woo_register_style', 5 );

/**
 * Enqueue scripts & styles.
 *
 * WooCommerce's own stylesheets load as they are; the theme's look goes on top (see docs/WOOCOMMERCE-PLAN.md).
 */
function wpbf_woo_scripts() {

	if ( ! apply_filters( 'wpbf_woocommerce_scripts', true ) ) {
		return;
	}

	// The theme's look, after WooCommerce's own stylesheets (they're registered by now, at priority 20).
	$wp_styles = wp_styles();

	$wp_styles->registered['wpbf-woocommerce']->deps = array_values( array_filter( array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general' ), 'wp_style_is' ) );
	wp_enqueue_style( 'wpbf-woocommerce' );

	// What builds on it comes after it: Premium's Woo styles (which also carry the Customizer CSS when Premium is
	// active) and the Customizer CSS file. Otherwise this stylesheet would beat the Customizer's Woo settings.
	foreach ( array( 'wpbf-premium-woocommerce', 'wpbf-customizer' ) as $handle ) {
		if ( isset( $wp_styles->registered[ $handle ] ) && ! in_array( 'wpbf-woocommerce', $wp_styles->registered[ $handle ]->deps, true ) ) {
			$wp_styles->registered[ $handle ]->deps[] = 'wpbf-woocommerce';
		}
	}

	// WooCommerce.
	wp_enqueue_script( 'wpbf-woocommerce', get_template_directory_uri() . '/assets/woocommerce/js/woocommerce.js', array( 'jquery' ), WPBF_VERSION, true );

	// Single add to cart ajax.
	if ( is_product() && 'yes' === get_option( 'woocommerce_enable_ajax_add_to_cart' ) && get_theme_mod( 'woocommerce_single_add_to_cart_ajax' ) ) {
		wp_enqueue_script( 'wpbf-woocommerce-single-add-to-cart-ajax', get_template_directory_uri() . '/assets/woocommerce/js/woocommerce-single-add-to-cart-ajax.js', array( 'jquery' ), WPBF_VERSION, true );
	}

}
add_action( 'wp_enqueue_scripts', 'wpbf_woo_scripts', 20 );

/**
 * The theme's look for the WooCommerce Cart and Checkout blocks.
 *
 * Woo prints its block styles late (usually at the end of the page), so ours prints at the very end, after them,
 * and only when Woo's block styles were printed on the page.
 */
function wpbf_woo_block_styles() {

	if ( ! apply_filters( 'wpbf_woocommerce_scripts', true ) ) {
		return;
	}

	$woo_block_styles = array_filter(
		wp_styles()->done,
		function ( $handle ) {
			return 0 === strpos( $handle, 'wc-blocks' );
		}
	);

	if ( ! $woo_block_styles ) {
		return;
	}

	wp_register_style( 'wpbf-woocommerce-blocks', get_template_directory_uri() . '/css/min/woocommerce-blocks-min.css', array(), WPBF_VERSION );
	wp_print_styles( 'wpbf-woocommerce-blocks' );

}
add_action( 'wp_footer', 'wpbf_woo_block_styles', 30 );

/**
 * Render WooCommerce customizer settings.
 */
function wpbf_do_woo_customizer_settings() {

	// WooCommerce Customizer settings.
	// Loaded only when the Customizer registers, at this point of the declaration order.
	Mapsteps\Wpbf\Customizer\Registry\Registry::add(
		function () {
			require_once WPBF_THEME_DIR . '/inc/integration/woocommerce/woocommerce-customizer-settings.php';
		}
	);

}
add_action( 'after_setup_theme', 'wpbf_do_woo_customizer_settings' );

// WooCommerce functions.
require_once WPBF_THEME_DIR . '/inc/integration/woocommerce/woocommerce-functions.php';

// WooCommerce customizer styles.
require_once WPBF_THEME_DIR . '/inc/integration/woocommerce/woocommerce-styles.php';

/**
 * Elementor integration.
 */
function wpbf_woo_elementor_integration() {
	require_once WPBF_THEME_DIR . '/inc/integration/woocommerce/woocommerce-elementor.php';
}
add_action( 'elementor/init', 'wpbf_woo_elementor_integration' );
