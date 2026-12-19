<?php
/**
 * Article none.
 *
 * Is displayed if there are no posts: a search without results, an empty category, tag, author or blog page.
 *
 * @package Page Builder Framework
 * @subpackage Template Parts
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

$headline = apply_filters( 'wpbf_no_post_headline', '' );
$text     = is_search() ? __( 'No results found.', 'page-builder-framework' ) : __( 'There are no posts here yet.', 'page-builder-framework' );
$text     = apply_filters( 'wpbf_no_post_content', $text );

// The same headline as with posts, unless the filter sets one.
if ( $headline ) {
	echo '<h1 class="entry-title" itemprop="headline">' . wp_kses_post( $headline ) . '</h1>';
} else {
	wpbf_archive_header();
}

?>

<div class="entry-content" itemprop="text">
	<p><?php echo wp_kses_post( $text ); ?></p>
</div>
