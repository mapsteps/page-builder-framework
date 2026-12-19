<?php
/**
 * Search form template.
 *
 * @package Page Builder Framework
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

global $wpbf_search_form_id;

if ( ! $wpbf_search_form_id ) {
	$wpbf_search_form_id = 1;
}

$prefix = 'searchform-';

?>

<form role="search" method="get" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">

	<label>

		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'page-builder-framework' ); ?></span>
		<input type="search" id="<?php echo esc_attr( $prefix . (int) $wpbf_search_form_id++ ); ?>" name="s" value="<?php the_search_query(); ?>" placeholder="<?php echo esc_attr( apply_filters( 'wpbf_search_placeholder', __( 'Search &hellip;', 'page-builder-framework' ) ) ); ?>" title="<?php echo esc_attr( apply_filters( 'wpbf_search_title', __( 'Press enter to search', 'page-builder-framework' ) ) ); ?>" />

		<?php if ( wpbf_svg_enabled() ) { ?>

			<button value="<?php esc_attr_e( 'Search', 'page-builder-framework' ); ?>">
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'page-builder-framework' ); ?></span>
				<?php echo wpbf_svg( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup from the theme. ?>
			</button>

		<?php } else { ?>

			<button value="<?php esc_attr_e( 'Search', 'page-builder-framework' ); ?>" class="wpbff wpbff-search">
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'page-builder-framework' ); ?></span>
			</button>

		<?php } ?>

	</label>

</form>
