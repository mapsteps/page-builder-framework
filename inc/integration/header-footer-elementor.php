<?php
/**
 * Header Footer Elementor integration (the plugin is now called Ultimate Addons for Elementor).
 *
 * See https://wordpress.org/plugins/header-footer-elementor/
 *
 * @package Page Builder Framework
 * @subpackage Integration
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * Render header if HFE header template exists.
 */
function wpbf_do_hfe_header() {

	if ( hfe_header_enabled() ) {
		hfe_render_header();
	}

}
add_action( 'wpbf_header', 'wpbf_do_hfe_header' );

/**
 * Render before footer if HFE before footer template exists.
 */
function wpbf_do_hfe_before_footer() {

	if ( hfe_is_before_footer_enabled() ) {
		hfe_render_before_footer();
	}

}
add_action( 'wpbf_before_footer', 'wpbf_do_hfe_before_footer' );

/**
 * Render footer if HFE footer template exists.
 */
function wpbf_do_hfe_footer() {

	if ( hfe_footer_enabled() ) {
		hfe_render_footer();
	}

}
add_action( 'wpbf_footer', 'wpbf_do_hfe_footer' );

/**
 * Remove theme header/footer if the respective HFE template is present.
 */
function wpbf_remove_header_footer_hfe() {

	if ( hfe_header_enabled() ) {
		remove_action( 'wpbf_header', 'wpbf_do_header' );
	}

	if ( hfe_footer_enabled() ) {
		remove_action( 'wpbf_footer', 'wpbf_do_footer' );
	}

}
add_action( 'wp', 'wpbf_remove_header_footer_hfe' );

/**
 * Add HFE theme support.
 */
function wpbf_header_footer_elementor() {
	add_theme_support( 'header-footer-elementor' );
}
add_action( 'after_setup_theme', 'wpbf_header_footer_elementor' );
