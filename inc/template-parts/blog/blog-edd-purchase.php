<?php
/**
 * EDD purchase button.
 *
 * The price and Purchase button (with the price options of a download that has several) on download archives, in
 * place of "Read more" (see wpbf_edd_archive_layout()).
 *
 * @package Page Builder Framework
 * @subpackage Template Parts
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

if ( function_exists( 'edd_get_purchase_link' ) ) {
	echo edd_get_purchase_link( array( 'download_id' => get_the_ID() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- EDD escapes its form.
}
