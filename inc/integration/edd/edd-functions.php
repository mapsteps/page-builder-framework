<?php
/**
 * Easy Digital Downloads functions.
 *
 * @package Page Builder Framework
 * @subpackage Integration/EDD
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * Determine if we're on an EDD product page.
 *
 * @return boolean.
 */
function wpbf_is_edd_single() {

	if ( is_singular( 'download' ) ) {
		return true;
	} else {
		return false;
	}

}

/**
 * Determine if we're on an EDD archive page.
 *
 * @return boolean.
 */
function wpbf_is_edd_archive() {

	if ( is_post_type_archive( 'download' ) || is_tax( 'download_category' ) || is_tax( 'download_tag' ) ) {
		return true;
	} else {
		return false;
	}

}

/**
 * Determine if we're on an EDD page.
 *
 * EDD 3 has a Confirmation page and a Receipt page: edd_is_success_page() only knows the Confirmation page when there
 * is one, so the Receipt page (EDD's "success_page" option) is checked on its own.
 *
 * @return boolean.
 */
function wpbf_is_edd_page() {

	$receipt_page = edd_get_option( 'success_page', false );

	if ( is_singular( 'download' ) || is_post_type_archive( 'download' ) || is_tax( 'download_category' ) || is_tax( 'download_tag' ) || edd_is_checkout() || edd_is_success_page() || ( $receipt_page && is_page( $receipt_page ) ) || edd_is_failed_transaction_page() || edd_is_purchase_history_page() ) {
		return true;
	} else {
		return false;
	}

}

/**
 * Register sidebars.
 */
function wpbf_edd_sidebar() {

	// Shop page sidebar.
	register_sidebar( array(
		'id'            => 'wpbf-edd-sidebar',
		'name'          => __( 'Easy Digital Downloads Sidebar', 'page-builder-framework' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="wpbf-widgettitle">',
		'after_title'   => '</h4>',
		'description'   => __( 'Widgets in this area will be shown on EDD archive pages.', 'page-builder-framework' ),
	) );

	// Product page sidebar.
	register_sidebar( array(
		'id'            => 'wpbf-edd-product-sidebar',
		'name'          => __( 'Easy Digital Downloads Product Page Sidebar', 'page-builder-framework' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="wpbf-widgettitle">',
		'after_title'   => '</h4>',
		'description'   => __( 'Widgets in this area will be shown on EDD product pages.', 'page-builder-framework' ),
	) );

}
add_action( 'widgets_init', 'wpbf_edd_sidebar' );

/**
 * Apply sidebars.
 *
 * @param string $sidebar The sidebar.
 *
 * @return string The updated sidebar.
 */
function wpbf_edd_sidebars( $sidebar ) {

	if ( wpbf_is_edd_archive() ) {

		$sidebar = 'wpbf-edd-sidebar';

	} elseif ( wpbf_is_edd_single() ) {

		$sidebar = 'wpbf-edd-product-sidebar';

	}

	return $sidebar;

}
add_filter( 'wpbf_do_sidebar', 'wpbf_edd_sidebars' );

/**
 * Filter sidebar layout.
 *
 * @param string $sidebar The sidebar layout.
 *
 * @return string The updated sidebar layout.
 */
function wpbf_edd_sidebar_layout( $sidebar ) {

	if ( wpbf_is_edd_single() ) {

		$edd_single_sidebar_layout = wpbf_mod( 'edd_single_sidebar_layout' );
		$single_sidebar_layout     = get_post_meta( get_the_ID(), 'wpbf_sidebar_position', true );

		if ( 'global' !== $edd_single_sidebar_layout ) {
			$sidebar = $edd_single_sidebar_layout;
		}

		// A download without its own choice has no meta (''): keep the Customizer's / global layout then.
		if ( $single_sidebar_layout && 'global' !== $single_sidebar_layout ) {
			$sidebar = $single_sidebar_layout;
		}

	}

	if ( wpbf_is_edd_archive() ) {

		$edd_sidebar_layout = wpbf_mod( 'edd_sidebar_layout' );

		if ( 'global' !== $edd_sidebar_layout ) {
			$sidebar = $edd_sidebar_layout;
		}

	}

	return $sidebar;

}
add_filter( 'wpbf_sidebar_layout', 'wpbf_edd_sidebar_layout' );

/**
 * Construct cart menu item.
 *
 * @param string $markup The wrapper element, li by default.
 *
 * @return string The cart menu item markup.
 */
function wpbf_edd_menu_item( $markup = 'li' ) {

	if ( wpbf_svg_enabled() ) {
		$icon = apply_filters( 'wpbf_edd_menu_item_icon', wpbf_svg( 'cart' ) );
	} else {
		$icon = apply_filters( 'wpbf_edd_menu_item_icon', '<i class="wpbff wpbff-' . esc_attr( get_theme_mod( 'edd_menu_item_icon', 'cart' ) ) . '"></i>' );
	}

	$css_classes = apply_filters( 'wpbf_edd_menu_item_classes', 'menu-item wpbf-edd-menu-item' );
	$title       = apply_filters( 'wpbf_edd_menu_item_title', __( 'Shopping Cart', 'page-builder-framework' ) );
	$cart_count  = edd_get_cart_quantity();
	$cart_url    = edd_get_checkout_uri();

	// Construct.
	$menu_item = '<' . $markup . ' class="' . esc_attr( $css_classes ) . '">';

	// The link's name for screen readers: "Shopping Cart", then the count ("2 items in cart"). No title attribute: screen
	// readers read it as well, so they said "Shopping Cart" twice.
	$menu_item .= '<a href="' . esc_url( $cart_url ) . '">';

	$menu_item .= '<span class="screen-reader-text">' . esc_html( $title ) . '</span>';

	$menu_item .= apply_filters( 'wpbf_edd_before_menu_item', '' );

	$menu_item .= $icon;

	if ( 'hide' !== get_theme_mod( 'edd_menu_item_count' ) ) {
		$menu_item .= '<span class="wpbf-edd-menu-item-count">' . wp_kses_data( $cart_count ) . '<span class="screen-reader-text"> ' . esc_html( _n( 'item in cart', 'items in cart', $cart_count, 'page-builder-framework' ) ) . '</span></span>';
	}

	$menu_item .= apply_filters( 'wpbf_edd_after_menu_item', '' );

	$menu_item .= '</a>';

	$menu_item .= apply_filters( 'wpbf_edd_menu_item_dropdown', '' );

	$menu_item .= '</' . $markup . '>';

	return $menu_item;

}

/**
 * Add cart menu item to main navigation.
 *
 * @param string $items The HTML list content for the menu items.
 * @param object $args The arguments.
 *
 * @return string The updated HTML.
 */
function wpbf_edd_menu_icon( $items, $args ) {

	// Stop right here if menu item is hidden.
	if ( 'hide' === get_theme_mod( 'edd_menu_item_desktop' ) ) {
		return $items;
	}

	// Hide if we're on non-EDD pages.
	if ( get_theme_mod( 'edd_menu_item_hide_if_not_edd' ) && ! wpbf_is_edd_page() ) {
		return $items;
	}

	// Stop here if we're on a off canvas menu.
	if ( wpbf_is_off_canvas_menu() ) {
		return $items;
	}

	// Finally, add menu item to main menu.
	if ( 'main_menu' === $args->theme_location ) {
		$items .= wpbf_edd_menu_item();
	}

	return $items;

}
add_filter( 'wp_nav_menu_items', 'wpbf_edd_menu_icon', 10, 2 );

/**
 * Add cart menu item to mobile navigation.
 */
function wpbf_edd_menu_icon_mobile() {

	// Stop right here if menu item is hidden.
	if ( 'hide' === get_theme_mod( 'edd_menu_item_mobile' ) ) {
		return;
	}

	// Hide if we're on non-EDD pages.
	if ( get_theme_mod( 'edd_menu_item_hide_if_not_edd' ) && ! wpbf_is_edd_page() ) {
		return;
	}

	// Construct.
	$menu_item  = '<ul class="wpbf-mobile-nav-item">';
	$menu_item .= wpbf_edd_menu_item();
	$menu_item .= '</ul>';

	echo $menu_item; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cart menu item markup, escaped where it is built.

}
add_action( 'wpbf_before_mobile_toggle', 'wpbf_edd_menu_icon_mobile' );

/**
 * EDD ajax.
 */
function wpbf_edd_ajax() {

	wp_enqueue_script( 'wpbf-edd-ajax', get_template_directory_uri() . '/assets/edd/js/edd-ajax.js', array( 'jquery' ), WPBF_VERSION, true );

	wp_localize_script(
		'wpbf-edd-ajax',
		'wpbf_edd_fragments',
		array(
			'ajaxurl' => function_exists( 'edd_get_ajax_url' ) ? edd_get_ajax_url() : admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'edd_ajax_nonce' ),
		)
	);

}
add_action( 'wp_enqueue_scripts', 'wpbf_edd_ajax' );

/**
 * EDD fragments.
 */
function wpbf_edd_fragments() {

	check_ajax_referer( 'edd_ajax_nonce', 'security' );

	echo wpbf_edd_menu_item(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cart menu item markup, escaped where it is built.
	die();

}
add_action( 'wp_ajax_wpbf_edd_fragments', 'wpbf_edd_fragments' );
add_action( 'wp_ajax_nopriv_wpbf_edd_fragments', 'wpbf_edd_fragments' );

/**
 * Download archives: the price and buy button instead of "Read more", no author and date.
 *
 * Downloads use the blog's archive layout. A download's author and date mean nothing to a buyer, and EDD's own
 * downloads grid shows the purchase button, so the archive does the same.
 *
 * @param array $layout The blog layout (template parts for header, content, footer).
 *
 * @return array The updated layout.
 */
function wpbf_edd_archive_layout( $layout ) {

	if ( ! wpbf_is_edd_archive() || ! function_exists( 'edd_get_purchase_link' ) ) {
		return $layout;
	}

	if ( is_array( $layout['template_parts_header'] ) ) {
		$layout['template_parts_header'] = array_values( array_diff( $layout['template_parts_header'], array( 'meta' ) ) );
	}

	$footer = is_array( $layout['template_parts_footer'] ) ? $layout['template_parts_footer'] : array();
	$footer = array_values( array_diff( $footer, array( 'readmore' ) ) );

	array_unshift( $footer, 'edd-purchase' );

	$layout['template_parts_footer'] = $footer;

	return $layout;

}
add_filter( 'wpbf_blog_layout', 'wpbf_edd_archive_layout' );

/**
 * Empty checkout: a button to the downloads (EDD only says "Your cart is empty.").
 *
 * @return string The button, or nothing when the downloads archive is switched off.
 */
function wpbf_edd_browse_downloads_button() {

	$url = get_post_type_archive_link( 'download' );

	if ( ! $url ) {
		return '';
	}

	// translators: %s: EDD's name for downloads (plural), "Downloads" by default.
	$text = apply_filters( 'wpbf_edd_browse_downloads_text', sprintf( __( 'Browse %s', 'page-builder-framework' ), edd_get_label_plural() ) );

	return '<p class="wpbf-edd-browse-downloads"><a class="wpbf-button wpbf-button-primary" href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a></p>';

}

/**
 * Empty checkout ([download_checkout] shortcode): the button below EDD's message.
 */
function wpbf_edd_empty_checkout() {

	echo wpbf_edd_browse_downloads_button(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in wpbf_edd_browse_downloads_button().

}
add_action( 'edd_cart_empty', 'wpbf_edd_empty_checkout', 20 );

/**
 * Empty checkout (Checkout block): the button below EDD's message.
 *
 * @param string $content The block's HTML.
 *
 * @return string The updated HTML.
 */
function wpbf_edd_empty_checkout_block( $content ) {

	if ( edd_get_cart_contents() || edd_cart_has_fees() ) {
		return $content;
	}

	return $content . wpbf_edd_browse_downloads_button();

}
add_filter( 'render_block_edd/checkout', 'wpbf_edd_empty_checkout_block' );

/**
 * Remove post navigation from EDD products.
 */
function wpbf_edd_remove_post_navigation() {

	if ( ! is_singular( 'download' ) ) {
		return;
	}

	remove_action( 'wpbf_post_links', 'wpbf_do_post_links' );

}
add_action( 'wp', 'wpbf_edd_remove_post_navigation' );
