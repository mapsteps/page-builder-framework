<?php
/**
 * Divi Builder integration.
 *
 * Divi's Theme Builder always replaces the theme's header and footer together, even if only one of them was made in
 * Divi. The other one is put back here.
 *
 * Both run outside Divi's page wrappers, so Divi's styles don't reach the theme's header and footer.
 *
 * @package Page Builder Framework
 * @subpackage Integration
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * Render the theme header if Divi only replaces the footer.
 *
 * @param int  $layout_id      The Divi header's ID, 0 if there is none.
 * @param bool $layout_enabled Whether the header area is switched on in Divi's Theme Builder.
 */
function wpbf_divi_do_header( $layout_id, $layout_enabled ) {

	if ( $layout_id || ! $layout_enabled ) {
		return;
	}

	do_action( 'wpbf_before_header' );
	do_action( 'wpbf_header' );
	do_action( 'wpbf_after_header' );

}
add_action( 'et_theme_builder_template_before_page_wrappers', 'wpbf_divi_do_header', 10, 2 );

/**
 * Render the theme footer if Divi only replaces the header.
 *
 * @param int  $layout_id      The Divi footer's ID, 0 if there is none.
 * @param bool $layout_enabled Whether the footer area is switched on in Divi's Theme Builder.
 */
function wpbf_divi_do_footer( $layout_id, $layout_enabled ) {

	if ( $layout_id || ! $layout_enabled ) {
		return;
	}

	do_action( 'wpbf_before_footer' );
	do_action( 'wpbf_footer' );
	do_action( 'wpbf_after_footer' );

}
add_action( 'et_theme_builder_template_after_page_wrappers', 'wpbf_divi_do_footer', 10, 2 );
