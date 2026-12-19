<?php
/**
 * Meta.
 *
 * Renders author/post meta on archives.
 *
 * @package Page Builder Framework
 * @subpackage Template Parts
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

// Pages show no author and date, in search results either.
if ( 'page' === get_post_type() ) {
	return;
}

wpbf_article_meta();
