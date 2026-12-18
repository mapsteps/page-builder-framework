<?php
/**
 * Test site: the settings switches (dev only, never shipped; bin/ is in .distignore).
 *
 * Each switch shows a layout or option for viewing only: it filters the setting for the current visitor, nothing is
 * saved and nothing reaches the stored Customizer CSS. Switches combine with "+", e.g. ?pbf=sticky+off-canvas.
 *
 * - 'mods':     theme mods (Customizer settings), id => value.
 * - 'settings': Premium's Theme Settings (option wpbf_settings), key => value.
 * - 'rtl':      right-to-left.
 *
 * @package Page Builder Framework
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * All switches, grouped as on the Test Index page.
 *
 * @return array Group label => array( switch key => array( 'label', 'mods'?, 'settings'?, 'rtl'?, 'premium'? ) ).
 */
function pbf_test_switches() {

	$pre_header_left  = 'Pre-header text, column one. <a href="#">A link</a>';
	$pre_header_right = 'Column two: [social]';

	return array(

		'Header layout' => array(
			'menu-left'             => array(
				'label' => 'Menu left, logo right',
				'mods'  => array( 'menu_position' => 'menu-left' ),
			),
			'menu-centered'         => array(
				'label' => 'Logo in the middle of the menu',
				'mods'  => array( 'menu_position' => 'menu-centered' ),
			),
			'menu-stacked'          => array(
				'label' => 'Stacked (logo above the menu)',
				'mods'  => array( 'menu_position' => 'menu-stacked' ),
			),
			'menu-stacked-advanced' => array(
				'label'   => 'Stacked Advanced (logo, text beside it, menu below)',
				'premium' => true,
				'mods'    => array(
					'menu_position'        => 'menu-stacked-advanced',
					'menu_stacked_wysiwyg' => 'Call us: <strong>+1 234 567 890</strong>',
				),
			),
			'off-canvas'            => array(
				'label'   => 'Off-canvas menu (right)',
				'premium' => true,
				'mods'    => array( 'menu_position' => 'menu-off-canvas' ),
			),
			'off-canvas-left'       => array(
				'label'   => 'Off-canvas menu (left)',
				'premium' => true,
				'mods'    => array( 'menu_position' => 'menu-off-canvas-left' ),
			),
			'push'                  => array(
				'label'   => 'Off-canvas pushes the page (add to an off-canvas switch)',
				'premium' => true,
				'mods'    => array( 'menu_off_canvas_push' => true ),
			),
			'overlay'               => array(
				'label'   => 'Dark overlay behind off-canvas menus (desktop and phone)',
				'premium' => true,
				'mods'    => array(
					'menu_overlay'        => true,
					'mobile_menu_overlay' => true,
				),
			),
			'full-screen'           => array(
				'label'   => 'Full-screen menu',
				'premium' => true,
				'mods'    => array( 'menu_position' => 'menu-full-screen' ),
			),
			'search-icon'           => array(
				'label' => 'Search icon in the menu (desktop and phone)',
				'mods'  => array(
					'menu_search_icon'        => true,
					'mobile_menu_search_icon' => true,
				),
			),
			'tagline'               => array(
				'label' => 'Site title with tagline (desktop and phone)',
				'mods'  => array(
					'menu_logo_description'        => true,
					'menu_logo_description_mobile' => true,
				),
			),
			'cta'                   => array(
				'label'   => 'Call-to-action button in the menu (desktop and phone)',
				'premium' => true,
				'mods'    => array(
					'cta_button'        => true,
					'cta_button_mobile' => true,
					'cta_button_text'   => 'Get started',
					'cta_button_url'    => '#',
				),
			),
		),

		'Header extras' => array(
			'pre-header'     => array(
				'label' => 'Pre-header, two columns (text with a link; social icons)',
				'mods'  => array(
					'pre_header_layout'     => 'two',
					'pre_header_column_one' => $pre_header_left,
					'pre_header_column_two' => $pre_header_right,
					'social_sortable'       => pbf_test_social_networks(),
				),
			),
			'pre-header-one' => array(
				'label' => 'Pre-header, one column',
				'mods'  => array(
					'pre_header_layout'     => 'one',
					'pre_header_column_one' => $pre_header_left,
				),
			),
			'sticky'         => array(
				'label'   => 'Sticky header',
				'premium' => true,
				'mods'    => array( 'menu_sticky' => true ),
			),
			'sticky-shrink'  => array(
				'label'   => 'Sticky header that shrinks, with shadow',
				'premium' => true,
				'mods'    => array(
					'menu_sticky'            => true,
					'menu_active_animation'  => 'shrink',
					'menu_active_box_shadow' => true,
				),
			),
			'sticky-hide'    => array(
				'label'   => 'Sticky header that hides when scrolling down',
				'premium' => true,
				'mods'    => array(
					'menu_sticky'           => true,
					'menu_active_animation' => 'scroll',
				),
			),
			'sticky-pre'     => array(
				'label'   => 'Sticky header with the pre-header inside it',
				'premium' => true,
				'mods'    => array(
					'menu_sticky'           => true,
					'pre_header_layout'     => 'one',
					'pre_header_column_one' => $pre_header_left,
					'pre_header_sticky'     => true,
				),
			),
			'transparent'    => array(
				'label'    => 'Transparent header on every page type',
				'premium'  => true,
				'settings' => array(
					'wpbf_transparent_header_global' => array( 'page', 'post', 'product', 'download', '404_page', 'front_page', 'search', 'archives', 'post_archives' ),
				),
			),
		),

		'Menu' => array(
			'menus' => array(
				'label' => 'Every menu place filled: phone (the main menu), pre-header and footer menus',
				'menus' => array(
					'mobile_menu'           => 'main-menu',
					'pre_header_menu'       => 'test-small-menu',
					'pre_header_menu_right' => 'test-small-menu',
					'footer_menu'           => 'test-small-menu',
					'footer_menu_right'     => 'test-small-menu',
				),
			),
			'test-menu' => array(
				'label' => 'Main menu: the full test menu (4 levels, descriptions, mega menu)',
				'menus' => array(
					'main_menu'   => 'test-menu',
					'mobile_menu' => 'test-menu',
				),
			),
			'hover-underlined' => array(
				'label'   => 'Hover effect: underlined (slides in)',
				'premium' => true,
				'mods'    => array(
					'menu_effect'           => 'underlined',
					'menu_effect_animation' => 'slide',
				),
			),
			'hover-boxed' => array(
				'label'   => 'Hover effect: boxed',
				'premium' => true,
				'mods'    => array( 'menu_effect' => 'boxed' ),
			),
			'hover-modern' => array(
				'label'   => 'Hover effect: modern',
				'premium' => true,
				'mods'    => array( 'menu_effect' => 'modern' ),
			),
			'sub-menu-down' => array(
				'label'   => 'Sub menus slide down',
				'premium' => true,
				'mods'    => array( 'sub_menu_animation' => 'down' ),
			),
			'sub-menu-zoom' => array(
				'label'   => 'Sub menus zoom in',
				'premium' => true,
				'mods'    => array( 'sub_menu_animation' => 'zoom-in' ),
			),
			'sub-menu-right' => array(
				'label' => 'Sub menus open to the right edge, with separators',
				'mods'  => array(
					'sub_menu_alignment' => 'right',
					'sub_menu_separator' => true,
				),
			),
			'mobile-default' => array(
				'label' => 'Phone menu: "Menu" button',
				'mods'  => array( 'mobile_menu_options' => 'menu-mobile-default' ),
			),
			'mobile-off-canvas' => array(
				'label'   => 'Phone menu: off-canvas',
				'premium' => true,
				'mods'    => array( 'mobile_menu_options' => 'menu-mobile-off-canvas' ),
			),
			'mobile-collapse' => array(
				'label' => 'Phone menu: opening a sub menu closes the others',
				'mods'  => array( 'mobile_sub_menu_auto_collapse' => true ),
			),
		),

		'Page layout' => array(
			'boxed'           => array(
				'label' => 'Boxed page with shadow',
				'mods'  => array(
					'page_boxed'            => true,
					'page_boxed_box_shadow' => true,
				),
			),
			'sidebar-left'    => array(
				'label' => 'Sidebar left (everywhere)',
				'mods'  => array( 'sidebar_position' => 'left' ),
			),
			'no-sidebar'      => array(
				'label' => 'No sidebar (everywhere)',
				'mods'  => array( 'sidebar_position' => 'none' ),
			),
			'breadcrumbs'     => array(
				'label' => 'Breadcrumbs on every page type, above the content',
				'mods'  => array(
					'breadcrumbs_toggle' => true,
					'breadcrumbs'        => array( 'front_page', 'archive', 'single', 'search', '404', 'page' ),
				),
			),
			'breadcrumbs-bar' => array(
				'label' => 'Breadcrumbs on every page type, as a bar below the header',
				'mods'  => array(
					'breadcrumbs_toggle'   => true,
					'breadcrumbs'          => array( 'front_page', 'archive', 'single', 'search', '404', 'page' ),
					'breadcrumbs_position' => 'header',
				),
			),
			'scrolltop'       => array(
				'label' => 'Scroll-to-top button',
				'mods'  => array( 'layout_scrolltop' => true ),
			),
			'scrolltop-left'  => array(
				'label' => 'Scroll-to-top button on the left',
				'mods'  => array(
					'layout_scrolltop'   => true,
					'scrolltop_position' => 'left',
				),
			),
		),

		'Footer' => array(
			'footer-menus'      => array(
				'label' => 'Footer bar with both menus',
				'mods'  => array(
					'footer_column_one_layout' => 'menu',
					'footer_column_two_layout' => 'menu',
				),
			),
			'footer-one'        => array(
				'label' => 'Footer bar, one column',
				'mods'  => array( 'footer_layout' => 'one' ),
			),
			'no-footer'         => array(
				'label' => 'No footer bar',
				'mods'  => array( 'footer_layout' => 'none' ),
			),
			'footer-widgets-5'  => array(
				'label'   => 'Footer widgets in five columns',
				'premium' => true,
				'mods'    => array( 'footer_widgets' => 'five' ),
			),
			'no-footer-widgets' => array(
				'label'   => 'No footer widgets',
				'premium' => true,
				'mods'    => array( 'footer_widgets' => 'disabled' ),
			),
			'sticky-footer'     => array(
				'label'   => 'Sticky footer (stays at the bottom on short pages)',
				'premium' => true,
				'mods'    => array( 'footer_sticky' => true ),
			),
		),

		'Blog' => array(
			'beside' => array(
				'label' => 'Archives: image beside the post',
				'mods'  => array( 'archive_layout' => 'beside' ),
			),
			'grid' => array(
				'label'   => 'Archives: grid',
				'premium' => true,
				'mods'    => array( 'archive_layout' => 'grid' ),
			),
			'masonry' => array(
				'label'   => 'Archives: masonry grid',
				'premium' => true,
				'mods'    => array(
					'archive_layout'       => 'grid',
					'archive_grid_masonry' => true,
				),
			),
			'infinite' => array(
				'label'   => 'Archives: infinite scroll',
				'premium' => true,
				'mods'    => array( 'archive_infinite_scroll' => true ),
			),
			'boxed-posts' => array(
				'label' => 'Boxed posts (archives and single posts)',
				'mods'  => array(
					'archive_post_style' => 'boxed',
					'single_post_style'  => 'boxed',
				),
			),
			'boxed-stretched' => array(
				'label' => 'Boxed posts with stretched images',
				'mods'  => array(
					'archive_post_style'           => 'boxed',
					'archive_boxed_image_streched' => true,
					'single_post_style'            => 'boxed',
					'single_boxed_image_stretched' => true,
				),
			),
			'full-posts' => array(
				'label' => 'Archives show the full post instead of the excerpt',
				'mods'  => array( 'archive_sortable_content' => array( 'post' ) ),
			),
			'all-meta' => array(
				'label' => 'All post details: author with avatar, date, comments, categories and tags',
				'mods'  => array(
					'blog_sortable_meta'      => array( 'author', 'date', 'comments' ),
					'blog_author_avatar'      => true,
					'archive_sortable_footer' => array( 'readmore', 'categories', 'tags' ),
					'single_sortable_footer'  => array( 'categories', 'tags' ),
				),
			),
			'readmore-text' => array(
				'label' => 'Read more as a text link',
				'mods'  => array( 'blog_read_more_link' => 'text' ),
			),
			'readmore-primary' => array(
				'label' => 'Read more as a primary button',
				'mods'  => array( 'blog_read_more_link' => 'primary' ),
			),
			'no-headline' => array(
				'label' => 'Archive titles without "Category:" in front',
				'mods'  => array( 'archive_headline' => 'hide_prefix' ),
			),
			'related' => array(
				'label'   => 'Related posts under single posts',
				'premium' => true,
				'mods'    => array( 'single_related_posts' => true ),
			),
			'related-list' => array(
				'label'   => 'Related posts as a list',
				'premium' => true,
				'mods'    => array(
					'single_related_posts'        => true,
					'single_related_posts_layout' => 'list',
				),
			),
			'post-nav-titles' => array(
				'label' => 'Previous / next links show the post titles',
				'mods'  => array( 'single_post_nav' => 'default' ),
			),
			'no-post-nav' => array(
				'label' => 'No previous / next links',
				'mods'  => array( 'single_post_nav' => 'hide' ),
			),
			'comment-pages' => array(
				'label'   => 'Comments split into pages (3 per page)',
				'options' => array(
					'page_comments'     => 1,
					'comments_per_page' => 3,
				),
			),
			'no-comments' => array(
				'label' => 'Comments switched off on posts',
				'mods'  => array( 'single_disable_comments' => true ),
			),
		),

		'Shop' => array(
			'shop-list' => array(
				'label' => 'Shop as a list',
				'mods'  => array( 'woocommerce_loop_layout' => 'list' ),
			),
			'shop-sidebar' => array(
				'label' => 'Shop and product page with sidebar',
				'mods'  => array(
					'woocommerce_sidebar_layout'        => 'right',
					'woocommerce_single_sidebar_layout' => 'right',
				),
			),
			'shop-all-parts' => array(
				'label' => 'Shop shows every part: category, title, rating, price, button, excerpt',
				'mods'  => array( 'woocommerce_loop_sortable_content' => array( 'category', 'title', 'rating', 'price', 'add_to_cart', 'excerpt' ) ),
			),
			'sale-inside' => array(
				'label' => 'Square sale badge inside the image',
				'mods'  => array(
					'woocommerce_loop_sale_position' => 'inside',
					'woocommerce_loop_sale_layout'   => 'square',
				),
			),
			'shop-infinite' => array(
				'label'   => 'Shop: infinite scroll',
				'premium' => true,
				'mods'    => array( 'woocommerce_loop_infinite_scroll' => 'enabled' ),
			),
			'no-filter' => array(
				'label'   => 'Shop without the Filter button',
				'premium' => true,
				'mods'    => array( 'woocommerce_loop_off_canvas_sidebar' => 'disabled' ),
			),
			'product-right' => array(
				'label' => 'Product page: image on the right, separator, modern tabs',
				'mods'  => array(
					'woocommerce_single_alignment'         => 'right',
					'woocommerce_single_summary_separator' => 'show',
					'woocommerce_single_tabs'              => 'modern',
				),
			),
			'no-qty-buttons' => array(
				'label' => 'Quantity fields without + / - buttons',
				'mods'  => array( 'woocommerce_quantity_buttons' => 'hide' ),
			),
			'ajax-cart' => array(
				'label' => 'Product page adds to the cart without reloading',
				'mods'  => array( 'woocommerce_single_add_to_cart_ajax' => true ),
			),
			'checkout-side' => array(
				'label' => 'Classic checkout side by side',
				'mods'  => array( 'woocommerce_checkout_layout' => 'side' ),
			),
			'distraction-free' => array(
				'label'   => 'Checkout without the header (distraction-free)',
				'premium' => true,
				'mods'    => array( 'woocommerce_distraction_free_checkout' => true ),
			),
			'cart-label' => array(
				'label'   => 'Header cart: bag icon with "Cart" label',
				'premium' => true,
				'mods'    => array(
					'woocommerce_menu_item_icon'  => 'bag',
					'woocommerce_menu_item_label' => 'show',
				),
			),
			'cart-popup' => array(
				'label'   => 'Header cart opens briefly after adding (needs sticky)',
				'premium' => true,
				'mods'    => array(
					'menu_sticky'                          => true,
					'woocommerce_menu_item_dropdown_popup' => true,
				),
			),
			'edd-sidebar' => array(
				'label' => 'EDD downloads with sidebar on the left',
				'mods'  => array(
					'edd_sidebar_layout'        => 'left',
					'edd_single_sidebar_layout' => 'left',
				),
			),
		),

		'Social icons' => array(
			'social' => array(
				'label'   => 'Social icons (all networks), default style',
				'premium' => true,
				'mods'    => array( 'social_sortable' => pbf_test_social_networks() ),
			),
			'social-brand' => array(
				'label'   => 'Social icons: brand colors, rounded',
				'premium' => true,
				'mods'    => array(
					'social_sortable' => pbf_test_social_networks(),
					'social_styles'   => 'wpbf-social-style-brand',
					'social_shapes'   => 'wpbf-social-shape-rounded',
				),
			),
			'social-filled' => array(
				'label'   => 'Social icons: filled, boxed, large',
				'premium' => true,
				'mods'    => array(
					'social_sortable' => pbf_test_social_networks(),
					'social_styles'   => 'wpbf-social-style-filled',
					'social_shapes'   => 'wpbf-social-shape-boxed',
					'social_sizes'    => 'wpbf-social-size-large',
				),
			),
			'social-grey' => array(
				'label'   => 'Social icons: grey',
				'premium' => true,
				'mods'    => array(
					'social_sortable' => pbf_test_social_networks(),
					'social_styles'   => 'wpbf-social-style-grey',
				),
			),
		),

		'Premium Theme Settings' => array(
			'css-file' => array(
				'label'    => 'Customizer CSS as a file instead of inline',
				'premium'  => true,
				'settings' => array( 'wpbf_clean_head' => array( 'css_file' ) ),
			),
			'svg-icons' => array(
				'label'    => 'SVG icons instead of the icon font',
				'premium'  => true,
				'settings' => array( 'wpbf_clean_head' => array( 'enable_svg' ) ),
			),
			'no-woo-elsewhere' => array(
				'label'    => 'No WooCommerce styles and scripts outside the shop',
				'premium'  => true,
				'settings' => array( 'wpbf_clean_head' => array( 'remove_woo_scripts' ) ),
			),
			'breakpoints' => array(
				'label'    => 'Custom breakpoints: phone 600px, medium 900px, desktop 1100px',
				'premium'  => true,
				'settings' => array(
					'wpbf_breakpoint_mobile'  => '600',
					'wpbf_breakpoint_medium'  => '900',
					'wpbf_breakpoint_desktop' => '1100',
				),
			),
			'full-width-pages' => array(
				'label'    => 'Every page full width, without title',
				'premium'  => true,
				'settings' => array(
					'wpbf_fullwidth_global'   => array( 'page' ),
					'wpbf_removetitle_global' => array( 'page' ),
				),
			),
		),

		'Environment' => array(
			'rtl' => array(
				'label' => 'Right-to-left',
				'rtl'   => true,
			),
			'no-admin-bar' => array(
				'label'     => 'Without the admin bar (as visitors see it)',
				'admin_bar' => false,
			),
			'logged-out' => array(
				'label' => 'As a logged-out visitor',
				'user'  => '',
			),
			'student' => array(
				'label' => 'As the LifterLMS test student (Sam Student)',
				'user'  => 'pbf-test-student',
			),
			'llms-plain' => array(
				'label'  => "LifterLMS without the theme's styles (layout only)",
				'remove' => array(
					array( 'wp_enqueue_scripts', 'wpbf_lifterlms_scripts', 10 ),
					array( 'wpbf_after_customizer_css', 'wpbf_do_lifterlms_customizer_css', 10 ),
				),
			),
			'llms-register' => array(
				'label'   => 'LifterLMS dashboard: registration form beside the login',
				'options' => array( 'lifterlms_enable_myaccount_registration' => 'yes' ),
			),
		),
	);
}

/**
 * Social networks with their links, for the switches that show social icons.
 *
 * @return array The networks in order.
 */
function pbf_test_social_networks() {

	return array( 'facebook', 'twitter', 'instagram', 'youtube', 'linkedin', 'pinterest', 'tiktok', 'github', 'dribbble', 'tumblr', 'whatsapp', 'rss', 'email' );

}

/**
 * All switches in one flat list.
 *
 * @return array Switch key => switch.
 */
function pbf_test_switches_flat() {

	$flat = array();

	foreach ( pbf_test_switches() as $group => $switches ) {
		foreach ( $switches as $key => $switch ) {
			$flat[ $key ] = $switch + array( 'group' => $group );
		}
	}

	return $flat;

}
