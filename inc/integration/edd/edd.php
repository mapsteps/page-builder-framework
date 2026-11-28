<?php
/**
 * Easy Digital Downloads integration.
 *
 * @package Page Builder Framework
 * @subpackage Integration/EDD
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * Enqueue scripts & styles.
 */
function wpbf_edd_scripts() {

	wp_dequeue_style( 'edd-styles' );
	wp_deregister_style( 'edd-styles' );

	if ( class_exists( 'EDD_Software_Licensing' ) ) {

		wp_dequeue_style( 'edd-sl-styles' );
		wp_deregister_style( 'edd-sl-styles' );

	}

	// EDD default style.
	wp_enqueue_style( 'wpbf-edd', get_template_directory_uri() . '/css/min/edd-min.css', '', WPBF_VERSION );

}
add_action( 'wp_enqueue_scripts', 'wpbf_edd_scripts', 10 );

/**
 * The theme's look for EDD blocks (checkout, login, register, ...).
 *
 * EDD prints each block's styles where the block is used (at the end of the page), so ours prints at the very end,
 * after them, and only when EDD's block styles were printed on the page.
 */
function wpbf_edd_block_styles() {

	$edd_block_styles = array_filter(
		wp_styles()->done,
		function ( $handle ) {
			return 0 === strpos( $handle, 'edd-' ) && '-style' === substr( $handle, -6 );
		}
	);

	if ( empty( $edd_block_styles ) ) {
		return;
	}

	wp_register_style( 'wpbf-edd-blocks', get_template_directory_uri() . '/css/min/edd-blocks-min.css', array(), WPBF_VERSION );
	wp_print_styles( 'wpbf-edd-blocks' );

}
add_action( 'wp_footer', 'wpbf_edd_block_styles', 30 );

/**
 * Render EDD customizer settings.
 */
function wpbf_do_edd_customizer_settings() {

	// EDD Customizer settings.
	// Loaded only when the Customizer registers, at this point of the declaration order.
	Mapsteps\Wpbf\Customizer\Registry\Registry::add(
		function () {
			require_once WPBF_THEME_DIR . '/inc/integration/edd/edd-customizer-settings.php';
		}
	);

}
add_action( 'after_setup_theme', 'wpbf_do_edd_customizer_settings' );

// EDD functions.
require_once WPBF_THEME_DIR . '/inc/integration/edd/edd-functions.php';

// EDD customizer styles.
require_once WPBF_THEME_DIR . '/inc/integration/edd/edd-styles.php';
