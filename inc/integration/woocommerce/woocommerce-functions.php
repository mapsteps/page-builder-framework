<?php
/**
 * WooCommerce functions.
 *
 * @package Page Builder Framework
 * @subpackage Integration/WooCommerce
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * Deregister defaults.
 */
function wpbf_woo_deregister_defaults() {

	// Default sidebar.
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	// Default wrappers.
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

	// Loop.
	remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );

}
add_action( 'wp', 'wpbf_woo_deregister_defaults', 10 );

/**
 * Register defaults.
 */
function wpbf_woo_register_defaults() {
	add_action( 'woocommerce_after_shop_loop_item', 'wpbf_woo_loop_content' );
}
add_action( 'wp', 'wpbf_woo_register_defaults', 20 );

/**
 * Remove first & last classes from loop.
 *
 * @param array $classes The post classes.
 *
 * @return array The updated post classes.
 */
function wpbf_woo_loop_remove_first_last_class( $classes ) {

	if ( 'product' === get_post_type() ) {
		$classes = array_diff( $classes, array( 'first', 'last' ) );
	}

	return $classes;

}
add_filter( 'post_class', 'wpbf_woo_loop_remove_first_last_class', 21 );

/**
 * Register sidebars.
 */
function wpbf_woo_sidebar() {

	// Shop page sidebar.
	register_sidebar(
		array(
			'id'            => 'wpbf-woocommerce-sidebar',
			'name'          => __( 'WooCommerce Sidebar', 'page-builder-framework' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="wpbf-widgettitle">',
			'after_title'   => '</h4>',
			'description'   => __( 'Widgets in this area will be shown on WooCommerce archive pages.', 'page-builder-framework' ),
		)
	);

	// Product page sidebar.
	register_sidebar(
		array(
			'id'            => 'wpbf-woocommerce-product-sidebar',
			'name'          => __( 'WooCommerce Product Page Sidebar', 'page-builder-framework' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="wpbf-widgettitle">',
			'after_title'   => '</h4>',
			'description'   => __( 'Widgets in this area will be shown on WooCommerce product pages.', 'page-builder-framework' ),
		)
	);

}
add_action( 'widgets_init', 'wpbf_woo_sidebar' );

/**
 * Filter sidebars.
 *
 * @param string $sidebar The sidebar.
 *
 * @return string The updated sidebar.
 */
function wpbf_woo_sidebars( $sidebar ) {

	if ( is_woocommerce() ) {

		if ( is_product() ) {
			$sidebar = 'wpbf-woocommerce-product-sidebar';
		} else {
			$sidebar = 'wpbf-woocommerce-sidebar';
		}
	}

	return $sidebar;

}
add_filter( 'wpbf_do_sidebar', 'wpbf_woo_sidebars' );

/**
 * Construct starting wrapper.
 */
function wpbf_woo_output_content_wrapper() {

	$grid_gap = wpbf_mod( 'sidebar_gap' );

	echo '<div id="content">';

	do_action( 'wpbf_content_open' );

	wpbf_inner_content();

	do_action( 'wpbf_inner_content_open' );

	echo '<div class="wpbf-grid wpbf-main-grid wpbf-grid-' . esc_attr( $grid_gap ) . '">';

	do_action( 'wpbf_sidebar_left' );

	echo '<main id="main" class="wpbf-main wpbf-medium-2-3' . esc_attr( wpbf_archive_class() ) . '">';

	do_action( 'wpbf_main_content_open' );

}
add_action( 'woocommerce_before_main_content', 'wpbf_woo_output_content_wrapper', 10 );

/**
 * Construct closing wrapper.
 */
function wpbf_woo_output_content_wrapper_end() {

	do_action( 'wpbf_main_content_close' );

	echo '</main>';

	do_action( 'wpbf_sidebar_right' );

	echo '</div>';

	do_action( 'wpbf_inner_content_close' );

	wpbf_inner_content_close();

	do_action( 'wpbf_content_close' );

	echo '</div>';

}
add_action( 'woocommerce_after_main_content', 'wpbf_woo_output_content_wrapper_end', 10 );

/**
 * Filter sidebar layout.
 *
 * @param string $sidebar The sidebar layout.
 *
 * @return string The updated sidebar layout.
 */
function wpbf_woo_sidebar_layout( $sidebar ) {

	if ( is_product() ) {

		$sidebar = wpbf_mod( 'woocommerce_single_sidebar_layout' );

		$id               = get_the_ID();
		$sidebar_position = get_post_meta( $id, 'wpbf_sidebar_position', true );

		if ( $sidebar_position && 'global' !== $sidebar_position ) {
			$sidebar = $sidebar_position;
		}
	} elseif ( is_shop() || is_product_category() || is_product_taxonomy() ) {

		$sidebar = wpbf_mod( 'woocommerce_sidebar_layout' );

	}

	return $sidebar;

}
add_filter( 'wpbf_sidebar_layout', 'wpbf_woo_sidebar_layout' );

/**
 * Apply content/archive class.
 *
 * @param string $archive_class The archive class.
 *
 * @return string The updated archive class.
 */
function wpbf_woo_archive_class( $archive_class ) {

	if ( is_product() ) {

		$archive_class = ' wpbf-product-content';

	} elseif ( is_shop() || is_product_category() ) {

		$archive_class = ' wpbf-product-archive';

	}

	return $archive_class;

}
add_filter( 'wpbf_archive_class', 'wpbf_woo_archive_class' );

/**
 * Construct starting product loop wrapper.
 *
 * @param string $start The loop start output.
 */
function wpbf_woo_product_loop_start( $start ) {

	/**
	 * Only use this if you 100% know what you are doing.
	 * Allows us and 3rd parties to remove Page Builder Frameworks WooCommerce product loop wrappers.
	 */
	if ( ! apply_filters( 'wpbf_woo_product_loop_wrapper', true ) ) {
		return $start;
	}

	// This should help with better supporting Elementor.
	// Since this class is only present on loops created with Elementor, this is save to add globally
	// if Elementor is installed.
	if ( class_exists( '\Elementor\Plugin' ) ) {
		$elementor_support = ' elementor-grid';
	} else {
		$elementor_support = '';
	}

	$products_per_row   = json_decode( get_theme_mod( 'woocommerce_loop_products_per_row' ), true );
	$desktop_breakpoint = wpbf_get_theme_mod_value( $products_per_row, 'desktop', 4, true );
	$tablet_breakpoint  = wpbf_get_theme_mod_value( $products_per_row, 'tablet', 3, true );
	$mobile_breakpoint  = wpbf_get_theme_mod_value( $products_per_row, 'mobile', 1, true );
	$grid_gap           = wpbf_mod( 'woocommerce_loop_grid_gap' );

	return '<ul class="wpbf-grid wpbf-grid-' . esc_attr( $grid_gap ) . ' wpbf-grid-1-' . esc_attr( $mobile_breakpoint ) . ' wpbf-grid-small-1-' . esc_attr( $tablet_breakpoint ) . ' wpbf-grid-large-1-' . esc_attr( $desktop_breakpoint ) . ' products' . $elementor_support . ' columns-' . esc_attr( $desktop_breakpoint ) . '">';

}
add_filter( 'woocommerce_product_loop_start', 'wpbf_woo_product_loop_start', 0 );

/**
 * Construct ending product loop wrapper.
 *
 * @param string $end The loop end output.
 */
function wpbf_woo_product_loop_end( $end ) {

	/**
	 * Only use this if you 100% know what you are doing.
	 * Allows us and 3rd parties to remove Page Builder Frameworks WooCommerce product loop wrappers.
	 */
	if ( ! apply_filters( 'wpbf_woo_product_loop_wrapper', true ) ) {
		return $end;
	}

	return '</ul>';

}
add_filter( 'woocommerce_product_loop_end', 'wpbf_woo_product_loop_end', 0 );

/**
 * Construct starting product wrapper.
 */
function wpbf_woo_loop_product_wrap_start() {
	echo '<div class="wpbf-woo-product-wrapper wpbf-clearfix">';
}
add_action( 'woocommerce_before_shop_loop_item', 'wpbf_woo_loop_product_wrap_start', 0 );

/**
 * Construct ending product wrapper.
 */
function wpbf_woo_loop_product_wrap_end() {
	echo '</div>';
}
add_action( 'woocommerce_after_shop_loop_item', 'wpbf_woo_loop_product_wrap_end', 100 );

/**
 * Construct starting thumbnail wrapper.
 */
function wpbf_woo_loop_thumbnail_wrap_start() {

	echo '<div class="wpbf-woo-loop-thumbnail-wrapper">';
	echo '<a href="' . esc_url( get_the_permalink() ) . '" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">';

}
add_action( 'woocommerce_before_shop_loop_item_title', 'wpbf_woo_loop_thumbnail_wrap_start', 5 );

/**
 * Construct ending thumbnail wrapper.
 */
function wpbf_woo_loop_thumbnail_wrap_end() {

	echo '</a>';
	echo '</div>';

}
add_action( 'woocommerce_before_shop_loop_item_title', 'wpbf_woo_loop_thumbnail_wrap_end', 12 );

/**
 * Remove sale badge from loop.
 */
function wpbf_woo_loop_remove_sale_badge() {

	$sale_badge_position = get_theme_mod( 'woocommerce_loop_sale_position' );

	if ( $sale_badge_position && 'none' === $sale_badge_position ) {
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
	}

}
add_action( 'wp', 'wpbf_woo_loop_remove_sale_badge' );

/**
 * Hide WooCommerce page title on archives.
 *
 * @param string $page_title The page title.
 *
 * @return boolean|string Wether to display the page title or not.
 */
function wpbf_woo_loop_remove_page_title( $page_title ) {

	if ( get_theme_mod( 'woocommerce_loop_remove_page_title' ) ) {
		$page_title = false;
	}

	return $page_title;

}
add_filter( 'woocommerce_show_page_title', 'wpbf_woo_loop_remove_page_title' );

/**
 * Remove WooCommerce breadcrumbs from shop pages.
 */
function wpbf_woo_loop_remove_breadcrumbs() {

	if ( get_theme_mod( 'woocommerce_loop_remove_breadcrumbs' ) ) {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0 );
	}

}
add_action( 'wp', 'wpbf_woo_loop_remove_breadcrumbs' );

/**
 * Remove the results count from shop pages.
 */
function wpbf_woo_loop_remove_result_count() {

	if ( get_theme_mod( 'woocommerce_loop_remove_result_count' ) ) {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	}

}
add_action( 'wp', 'wpbf_woo_loop_remove_result_count' );

/**
 * Remove the sorting dropdown from shop pages.
 */
function wpbf_woo_loop_remove_ordering() {

	if ( get_theme_mod( 'woocommerce_loop_remove_ordering' ) ) {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	}

}
add_action( 'wp', 'wpbf_woo_loop_remove_ordering' );

/**
 * Construct out of stock notice.
 */
function wpbf_woo_loop_out_of_stock() {

	$out_of_stock_notice = get_theme_mod( 'woocommerce_loop_out_of_stock_notice' );

	if ( ! $out_of_stock_notice || 'hide' !== $out_of_stock_notice ) {

		$out_of_stock        = get_post_meta( get_the_ID(), '_stock_status', true );
		$out_of_stock_string = apply_filters( 'wpbf_woo_loop_out_of_stock_string', __( 'Out of stock', 'page-builder-framework' ) );

		if ( 'outofstock' === $out_of_stock ) {
			echo '<span class="wpbf-woo-loop-out-of-stock">' . esc_html( $out_of_stock_string ) . '</span>';
		}
	}

}
add_action( 'woocommerce_before_shop_loop_item_title', 'wpbf_woo_loop_out_of_stock', 11 );

/**
 * Add parent category to loop.
 */
function wpbf_woo_loop_category() {

	?>
	<span class="wpbf-woo-product-category">
		<?php
		global $product;
		$categories = function_exists( 'wc_get_product_category_list' ) ? wc_get_product_category_list( get_the_ID(), ',', '', '' ) : $product->get_categories( ',', '', '' );

		$categories = wp_strip_all_tags( $categories );
		if ( $categories ) {
			list( $parent_category ) = explode( ',', $categories );
			echo esc_html( $parent_category );
		}
		?>
	</span>
	<?php

}

/**
 * Construct loop title.
 */
function wpbf_woo_loop_title() {

	echo '<a href="' . esc_url( get_the_permalink() ) . '" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">';
	echo '<h3 class="woocommerce-loop-product__title">' . wp_kses_post( get_the_title() ) . '</h3>';
	echo '</a>';

}

/**
 * Construct loop short description.
 */
function wpbf_woo_loop_short_description() {

	if ( has_excerpt() ) {
		?>
		<div class="wpbf-woo-loop-excerpt">
			<?php the_excerpt(); ?>
		</div>
		<?php
	}

}

/**
 * Construct sortable loop content.
 */
function wpbf_woo_loop_content() {

	$content = wpbf_mod( 'woocommerce_loop_sortable_content' );

	if ( is_array( $content ) && ! empty( $content ) ) {

		do_action( 'wpbf_woo_loop_before_summary' );
		echo '<div class="wpbf-woo-loop-summary">';
		do_action( 'wpbf_woo_loop_summary_open' );

		foreach ( $content as $value ) {

			switch ( $value ) {
				case 'title':
					do_action( 'wpbf_woo_loop_before_title' );
					wpbf_woo_loop_title();
					do_action( 'wpbf_woo_loop_after_title' );
					break;
				case 'price':
					do_action( 'wpbf_woo_loop_before_price' );
					woocommerce_template_loop_price();
					do_action( 'wpbf_woo_loop_after_price' );
					break;
				case 'rating':
					do_action( 'wpbf_woo_loop_before_rating' );
					woocommerce_template_loop_rating();
					do_action( 'wpbf_woo_loop_after_rating' );
					break;
				case 'excerpt':
					do_action( 'wpbf_woo_loop_before_excerpt' );
					wpbf_woo_loop_short_description();
					do_action( 'wpbf_woo_loop_after_excerpt' );
					break;
				case 'add_to_cart':
					do_action( 'wpbf_woo_loop_before_add_to_cart' );
					woocommerce_template_loop_add_to_cart();
					do_action( 'wpbf_woo_loop_after_add_to_cart' );
					break;
				case 'category':
					do_action( 'wpbf_woo_loop_before_category' );
					wpbf_woo_loop_category();
					do_action( 'wpbf_woo_loop_after_category' );
					break;
				default:
					break;
			}
		}

		do_action( 'wpbf_woo_loop_summary_close' );
		echo '</div>';
		do_action( 'wpbf_woo_loop_after_summary' );

	}

}

/**
 * Products per row.
 */
function wpbf_loop_columns() {

	$products_per_row = get_theme_mod( 'woocommerce_loop_products_per_row' );
	$columns          = wpbf_get_theme_mod_value( $products_per_row, 'desktop', 4, true );

	return $columns;

}
add_filter( 'loop_shop_columns', 'wpbf_loop_columns' );

/**
 * Current menu item class.
 *
 * Add class to WooCommerce menu item if we're on the cart page.
 *
 * @param string $css_classes The css classes.
 *
 * @return string The updated css classes.
 */
function wpbf_woo_menu_item_class_current( $css_classes ) {

	if ( is_cart() ) {
		$css_classes .= ' current-menu-item';
	}

	return $css_classes;

}
add_filter( 'wpbf_woo_menu_item_classes', 'wpbf_woo_menu_item_class_current' );

/**
 * Construct cart menu item.
 *
 * @param string $markup The markup for the parent container.
 * Defaults to 'li' as it lives inside the main navigation by default.
 *
 * @return string The cart menu item.
 */
function wpbf_woo_menu_item( $markup = 'li' ) {

	if ( wpbf_svg_enabled() ) {
		$icon = apply_filters( 'wpbf_woo_menu_item_icon', wpbf_svg( get_theme_mod( 'woocommerce_menu_item_icon', 'cart' ) ) );
	} else {
		$icon = apply_filters( 'wpbf_woo_menu_item_icon', '<i class="wpbff wpbff-' . esc_attr( get_theme_mod( 'woocommerce_menu_item_icon', 'cart' ) ) . '"></i>' );
	}

	$css_classes = apply_filters( 'wpbf_woo_menu_item_classes', 'menu-item wpbf-woo-menu-item' );
	$title       = apply_filters( 'wpbf_woo_menu_item_title', __( 'Shopping Cart', 'page-builder-framework' ) );
	$cart_count  = WC()->cart->get_cart_contents_count();
	$cart_url    = wc_get_cart_url();

	// Construct.
	$menu_item = '<' . $markup . ' class="' . esc_attr( $css_classes ) . '">';

	// The link's name for screen readers: "Shopping Cart", then the count ("2 items in cart"). No title attribute: screen
	// readers read it as well, so they said "Shopping Cart" twice.
	$menu_item .= '<a href="' . esc_url( $cart_url ) . '">';

	$menu_item .= '<span class="screen-reader-text">' . esc_html( $title ) . '</span>';

	$menu_item .= apply_filters( 'wpbf_woo_before_menu_item', '' );

	$menu_item .= $icon;

	if ( 'hide' !== get_theme_mod( 'woocommerce_menu_item_count' ) ) {
		$menu_item .= '<span class="wpbf-woo-menu-item-count">' . wp_kses_data( $cart_count ) . '<span class="screen-reader-text"> ' . esc_html( _n( 'item in cart', 'items in cart', $cart_count, 'page-builder-framework' ) ) . '</span></span>';
	}

	$menu_item .= apply_filters( 'wpbf_woo_after_menu_item', '' );

	$menu_item .= '</a>';

	$menu_item .= apply_filters( 'wpbf_woo_menu_item_dropdown', '' );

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
function wpbf_woo_menu_icon( $items, $args ) {

	// Stop right here if menu item is hidden.
	if ( 'hide' === get_theme_mod( 'woocommerce_menu_item_desktop' ) ) {
		return $items;
	}

	// Hide if we're on non-WooCommerce pages.
	if ( get_theme_mod( 'woocommerce_menu_item_hide_if_not_wc' ) && ! is_woocommerce() && ! is_cart() && ! is_checkout() && ! is_account_page() ) {
		return $items;
	}

	// Stop here if we're on a off canvas menu.
	if ( wpbf_is_off_canvas_menu() ) {
		return $items;
	}

	// Finally, add menu item to main menu.
	if ( 'main_menu' === $args->theme_location ) {
		$items .= wpbf_woo_menu_item();
	}

	return $items;

}
add_filter( 'wp_nav_menu_items', 'wpbf_woo_menu_icon', 10, 2 );

/**
 * Add cart menu item to mobile navigation.
 */
function wpbf_woo_menu_icon_mobile() {

	// Stop right here if menu item is hidden.
	if ( 'hide' === get_theme_mod( 'woocommerce_menu_item_mobile' ) ) {
		return;
	}

	// Hide if we're on non-WooCommerce pages.
	if ( get_theme_mod( 'woocommerce_menu_item_hide_if_not_wc' ) && ! is_woocommerce() && ! is_cart() && ! is_checkout() && ! is_account_page() ) {
		return;
	}

	// Construct.
	$menu_item  = '<ul class="wpbf-mobile-nav-item">';
	$menu_item .= wpbf_woo_menu_item();
	$menu_item .= '</ul>';

	echo $menu_item; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cart menu item markup, escaped where it is built.

}
add_action( 'wpbf_before_mobile_toggle', 'wpbf_woo_menu_icon_mobile' );

/**
 * WooCommerce fragments.
 *
 * @param array $fragments The fragments.
 *
 * @return array The updated fragments.
 */
function wpbf_woo_fragments( $fragments ) {
	global $woocommerce;

	ob_start();
	echo wpbf_woo_menu_item(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cart menu item markup, escaped where it is built.
	$fragments['li.wpbf-woo-menu-item'] = ob_get_clean();

	ob_start();
	echo wpbf_woo_menu_item( 'div' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cart menu item markup, escaped where it is built.
	$fragments['div.wpbf-woo-menu-item'] = ob_get_clean();

	return $fragments;

}
add_filter( 'woocommerce_add_to_cart_fragments', 'wpbf_woo_fragments' );

/**
 * Give WooCommerce's stored cart menu item a name that changes with the cart menu item's settings.
 *
 * WooCommerce keeps the cart menu item in the visitor's browser and shows that stored copy on every page load until the
 * cart changes. Without this, a changed icon or "Count" setting only showed for visitors with something in the cart
 * after their cart changed (also in the Customizer preview, which reads the previewed values here). The Premium
 * Add-On does the same for its own cart menu item settings.
 *
 * @param string $name The storage name.
 *
 * @return string The storage name.
 */
function wpbf_woo_menu_item_fragment_name( $name ) {

	$values = array(
		get_theme_mod( 'woocommerce_menu_item_icon', 'cart' ),
		get_theme_mod( 'woocommerce_menu_item_count' ),
	);

	return $name . '_' . substr( md5( wp_json_encode( $values ) ), 0, 8 );

}
add_filter( 'woocommerce_cart_fragment_name', 'wpbf_woo_menu_item_fragment_name' );

/**
 * Prevent redirection inside `wpbf_woo_single_add_to_cart` ajax request.
 *
 * @param string $location The existing redirection url.
 * @param int    $status The redirection http status.
 *
 * @return string The modified redirection url.
 */
function wpbf_woo_single_add_to_cart_prevent_redirect( $location, $status ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Matches the wp_redirect filter signature.

	if ( ! wp_doing_ajax() || ! isset( $_POST['action'] ) || 'wpbf_woo_single_add_to_cart' !== $_POST['action'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only reads which Ajax action is running; nothing is saved here.
		return $location;
	}

	return false;

}
add_filter( 'wp_redirect', 'wpbf_woo_single_add_to_cart_prevent_redirect', 20, 2 );

/**
 * Ajax add to cart on product pages.
 *
 * @see wp-content/plugins/woocommerce/includes/class-wc-form-handler.php
 */
function wpbf_woo_single_add_to_cart() {

	// If product was successfully added to cart.
	if ( wc_notice_count( 'success' ) > 0 ) {
		$notices = wc_get_notices( 'success' );

		wc_clear_notices();
		wp_send_json_success( $notices );
	} else {
		// Errors and plain notices apart, so the script shows each in its own style.
		$notices = array(
			'error'  => wc_get_notices( 'error' ),
			'notice' => wc_get_notices( 'notice' ),
		);

		wc_clear_notices();
		wp_send_json_error( $notices, 401 );
	}

}
add_action( 'wp_ajax_wpbf_woo_single_add_to_cart', 'wpbf_woo_single_add_to_cart' );
add_action( 'wp_ajax_nopriv_wpbf_woo_single_add_to_cart', 'wpbf_woo_single_add_to_cart' );

/**
 * Add output before quantity input.
 */
function wpbf_woo_before_quantity_input_field() {
	?>

	<button type="button" class="wpbf-qty-control wpbf-qty-decrease">
		<span class="screen-reader-text"><?php esc_html_e( 'Decrease quantity', 'page-builder-framework' ); ?></span>
	</button>

	<?php
}

/**
 * Add output after quantity input.
 */
function wpbf_woo_after_quantity_input_field() {
	?>

	<button type="button" class="wpbf-qty-control wpbf-qty-increase">
		<span class="screen-reader-text"><?php esc_html_e( 'Increase quantity', 'page-builder-framework' ); ?></span>
	</button>

	<?php
}

/**
 * Add WooCommerce increase decrease button.
 */
function wpbf_woo_qty_increase_decrease_button() {
	if ( 'hide' === wpbf_mod( 'woocommerce_quantity_buttons' ) ) {
		return;
	}

	add_action( 'woocommerce_before_quantity_input_field', 'wpbf_woo_before_quantity_input_field' );
	add_action( 'woocommerce_after_quantity_input_field', 'wpbf_woo_after_quantity_input_field' );
}
add_action( 'wp', 'wpbf_woo_qty_increase_decrease_button' );

/**
 * Filter Nested Category Layout for WooCommerce product wrapper classes.
 *
 * @param array $classes The product wrapper classes.
 *
 * @return array $classes The updated product wrapper classes
 */
function wpbf_woo_nested_category_layout_classes( $classes ) {

	$products_per_row   = json_decode( get_theme_mod( 'woocommerce_loop_products_per_row' ), true );
	$desktop_breakpoint = wpbf_get_theme_mod_value( $products_per_row, 'desktop', 4, true );
	$tablet_breakpoint  = wpbf_get_theme_mod_value( $products_per_row, 'tablet', 3, true );
	$mobile_breakpoint  = wpbf_get_theme_mod_value( $products_per_row, 'mobile', 1, true );
	$grid_gap           = wpbf_mod( 'woocommerce_loop_grid_gap' );

	$classes[] = 'wpbf-grid wpbf-grid-' . esc_attr( $grid_gap ) . ' wpbf-grid-1-' . esc_attr( $mobile_breakpoint ) . ' wpbf-grid-small-1-' . esc_attr( $tablet_breakpoint ) . ' wpbf-grid-large-1-' . esc_attr( $desktop_breakpoint );

	return $classes;

}
add_filter( 'wc_nested_category_layout_loop_products_wrapper_classes', 'wpbf_woo_nested_category_layout_classes' );

/**
 * Disable WooCommere theme support.
 */
function wpbf_woo_disable_theme_support() {

	if ( get_theme_mod( 'woocommerce_single_disable_gallery_zoom' ) ) {
		remove_theme_support( 'wc-product-gallery-zoom' );
	}

	if ( get_theme_mod( 'woocommerce_single_disable_gallery_slider' ) ) {
		remove_theme_support( 'wc-product-gallery-slider' );
	}

	if ( get_theme_mod( 'woocommerce_single_disable_gallery_lightbox' ) ) {
		remove_theme_support( 'wc-product-gallery-lightbox' );
	}

}
add_action( 'wp', 'wpbf_woo_disable_theme_support' );
