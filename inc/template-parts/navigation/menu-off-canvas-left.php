<?php
/**
 * Off canvas menu left.
 *
 * @package Page Builder Framework
 * @subpackage Template Parts
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

if ( get_theme_mod( 'menu_overlay' ) ) {
	echo '<div class="wpbf-menu-overlay"></div>';
}

?>

<div class="wpbf-container wpbf-container-center wpbf-visible-large wpbf-nav-wrapper wpbf-menu-left">

	<div class="wpbf-grid wpbf-grid-collapse">

		<div class="wpbf-3-4 wpbf-menu-container">

			<div class="wpbf-menu-toggle-container">

				<?php do_action( 'wpbf_before_menu_toggle' ); ?>

				<?php if ( wpbf_svg_enabled() ) { ?>

					<button id="wpbf-menu-toggle" class="wpbf-nav-item wpbf-menu-toggle" aria-label="<?php esc_attr_e( 'Site Navigation', 'page-builder-framework' ); ?>" aria-controls="navigation" aria-expanded="false" aria-haspopup="true">
						<span class="screen-reader-text"><?php esc_html_e( 'Menu Toggle', 'page-builder-framework' ); ?></span>
						<?php echo wpbf_svg( 'hamburger' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup from the theme. ?>
					</button>

				<?php } else { ?>

					<button id="wpbf-menu-toggle" class="wpbf-nav-item wpbf-menu-toggle wpbff wpbff-hamburger" aria-label="<?php esc_attr_e( 'Site Navigation', 'page-builder-framework' ); ?>" aria-controls="navigation" aria-expanded="false" aria-haspopup="true">
						<span class="screen-reader-text"><?php esc_html_e( 'Menu Toggle', 'page-builder-framework' ); ?></span>
					</button>

				<?php } ?>

				<?php do_action( 'wpbf_after_menu_toggle' ); ?>

			</div>

		</div>

		<div class="wpbf-1-4 wpbf-logo-container">

			<?php get_template_part( 'inc/template-parts/logo/logo' ); ?>

		</div>

	</div>

</div>

<div class="wpbf-menu-off-canvas wpbf-menu-off-canvas-left wpbf-visible-large">

	<?php do_action( 'wpbf_before_main_menu' ); ?>

	<nav id="navigation" itemscope="itemscope" itemtype="https://schema.org/SiteNavigationElement" aria-labelledby="wpbf-menu-toggle">

		<?php do_action( 'wpbf_main_menu_open' ); ?>

		<?php do_action( 'wpbf_main_menu' ); ?>

		<?php do_action( 'wpbf_main_menu_close' ); ?>

	</nav>

	<?php do_action( 'wpbf_after_main_menu' ); ?>

	<?php if ( wpbf_svg_enabled() ) { ?>
		<span class="wpbf-close">
			<?php echo wpbf_svg( 'times' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup from the theme. ?>
		</span>
	<?php } else { ?>
		<i class="wpbf-close wpbff wpbff-times" aria-hidden="true"></i>
	<?php } ?>

</div>
