<?php
/**
 * Test site: the Test Index ([pbf_test_index] on the private page /test-index/). Dev only, never shipped.
 *
 * Every core feature of the theme and the Premium Add-On, each linked to the page (and switches) that show it.
 * Entries: array( label, where, switches, note ). "where" is a path ("shop/"), "post:<marker>" for test content
 * made by build-content.php, "llms:<what>" for a LifterLMS address with an ID in it, or "" for the home page.
 *
 * @package Page Builder Framework
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * The features, grouped.
 *
 * @return array Group => entries.
 */
function pbf_test_index_entries() {

	return array(

		'Content and page types' => array(
			array( 'Every element the theme styles (typography, lists, tables, buttons, forms, notices, grid, blocks …)', '', '', 'The front page.' ),
			array( 'Blog with pagination, sticky post, featured images (and posts without)', 'blog/', '' ),
			array( 'Category archive with description', 'category/sample-posts/', '' ),
			array( 'Nested categories', 'category/guides/advanced-guides/', '' ),
			array( 'Tag archive', 'tag/design/', '' ),
			array( 'Author archive with author box (bio, avatar)', 'author/pbf-test-author/', '' ),
			array( 'Date archive', gmdate( 'Y/m/' ), '' ),
			array( 'Search results', '?s=sample', '' ),
			array( 'Search without results', '?s=nothingfoundhere', '' ),
			array( '404 page', 'this-page-does-not-exist/', '' ),
			array( 'Single post with comments, replies, pingback, post author highlight', 'post:post-comments', '' ),
			array( 'Comments split into pages', 'post:post-comments', 'comment-pages' ),
			array( 'Comments closed (with existing comments)', 'post:post-closed', '' ),
			array( 'Password-protected post', 'post:post-password', '', 'Password: test' ),
			array( 'Post split into pages', 'post:post-paged', '' ),
			array( 'Very long post title', 'post:post-long', '' ),
			array( 'Post by the second author', 'post:post-author', '' ),
			array( 'Post with a hand-written excerpt (see it on the blog)', 'post:post-excerpt', '' ),
			array( 'Post without image, only text', 'post:post-no-image', '' ),
			array( 'Page with comments', 'post:page-comments', '' ),
			array( 'Page split into pages', 'post:page-paged', '' ),
			array( 'Breadcrumbs three levels deep', 'post:page-grandchild', 'breadcrumbs' ),
		),

		'Page options (metabox)' => array(
			array( 'Full width', 'post:page-full-width', '' ),
			array( 'Contained', 'post:page-contained', '' ),
			array( 'Custom width (800px)', 'post:page-custom-width', '' ),
			array( 'Without title', 'post:page-no-title', '' ),
			array( 'Without header and footer', 'post:page-no-header', '' ),
			array( 'Sidebar left / right on a page', 'post:page-sidebar-left', '', 'And "With sidebar on the right".' ),
			array( 'Transparent header on one page (Premium)', 'post:page-transparent', '' ),
			array( 'Transparent header with sticky (Premium)', 'post:page-transparent', 'sticky' ),
		),

		'Header' => array(
			array( 'Default header: logo left, menu right, header cart (Woo and EDD), sub menus 3 levels', '', '' ),
			array( 'Full test menu: 4 levels, descriptions, long label, mega menu', '', 'test-menu' ),
			array( 'Menu left', '', 'menu-left' ),
			array( 'Logo in the middle of the menu', '', 'menu-centered' ),
			array( 'Stacked', '', 'menu-stacked' ),
			array( 'Stacked Advanced (Premium)', '', 'menu-stacked-advanced' ),
			array( 'Off-canvas right (Premium)', '', 'off-canvas' ),
			array( 'Off-canvas left, pushing the page, with overlay (Premium)', '', 'off-canvas-left+push+overlay' ),
			array( 'Full-screen menu (Premium)', '', 'full-screen' ),
			array( 'Search icon in the menu', '', 'search-icon' ),
			array( 'Site title with tagline', '', 'tagline' ),
			array( 'Call-to-action button (Premium)', '', 'cta' ),
			array( 'Pre-header, two columns with menus and social icons', '', 'pre-header+menus' ),
			array( 'Pre-header, one column', '', 'pre-header-one' ),
			array( 'Sticky header (Premium), scroll down', 'blog/', 'sticky' ),
			array( 'Sticky header that shrinks, with shadow (Premium)', 'blog/', 'sticky-shrink' ),
			array( 'Sticky header that hides on scroll (Premium)', 'blog/', 'sticky-hide' ),
			array( 'Sticky header with the pre-header (Premium)', 'blog/', 'sticky-pre' ),
			array( 'Transparent header everywhere (Premium)', '', 'transparent' ),
			array( 'Hover effects: underlined / boxed / modern (Premium)', '', 'hover-underlined', 'Try hover-boxed and hover-modern too.' ),
			array( 'Sub menu animations: slide down / zoom (Premium)', '', 'sub-menu-down', 'And sub-menu-zoom.' ),
			array( 'Sub menus aligned right, with separators', '', 'sub-menu-right' ),
		),

		'Phone and tablet' => array(
			array( 'Phone menu (hamburger) with the full menu', '', 'menus', 'Narrow the window.' ),
			array( 'Phone menu: "Menu" button', '', 'menus+mobile-default' ),
			array( 'Phone menu: off-canvas (Premium)', '', 'menus+mobile-off-canvas+overlay' ),
			array( 'Phone menu: sub menus close each other', '', 'test-menu+mobile-collapse' ),
			array( 'Phone menu with search icon and call-to-action', '', 'menus+search-icon+cta' ),
		),

		'Page layout and footer' => array(
			array( 'Boxed page', '', 'boxed' ),
			array( 'Sidebar left everywhere', 'blog/', 'sidebar-left' ),
			array( 'No sidebar everywhere', 'blog/', 'no-sidebar' ),
			array( 'Breadcrumbs above the content', 'post:page-grandchild', 'breadcrumbs' ),
			array( 'Breadcrumbs as a bar below the header', 'post:post-long', 'breadcrumbs-bar' ),
			array( 'Scroll-to-top button (right / left)', 'blog/', 'scrolltop', 'And scrolltop-left.' ),
			array( 'Footer widgets in four columns (Premium)', '', '' ),
			array( 'Footer widgets in five columns (Premium)', '', 'footer-widgets-5' ),
			array( 'No footer widgets', '', 'no-footer-widgets' ),
			array( 'Footer bar with both menus', '', 'footer-menus+menus' ),
			array( 'Footer bar, one column / none', '', 'footer-one', 'And no-footer.' ),
			array( 'Sticky footer on a short page (Premium)', 'this-page-does-not-exist/', 'sticky-footer' ),
		),

		'Blog layouts' => array(
			array( 'Image beside the post', 'blog/', 'beside' ),
			array( 'Grid (Premium)', 'blog/', 'grid' ),
			array( 'Masonry grid (Premium)', 'blog/', 'masonry' ),
			array( 'Infinite scroll (Premium)', 'blog/', 'infinite' ),
			array( 'Boxed posts', 'blog/', 'boxed-posts' ),
			array( 'Boxed posts with stretched images (archive and single)', 'post:post-author', 'boxed-stretched' ),
			array( 'Full posts instead of excerpts', 'blog/', 'full-posts' ),
			array( 'All post details: avatar, comments count, tags', 'blog/', 'all-meta' ),
			array( 'Read more as text link / primary button', 'blog/', 'readmore-text', 'And readmore-primary.' ),
			array( 'Archive titles without "Category:"', 'category/sample-posts/', 'no-headline' ),
			array( 'Related posts, grid / list (Premium)', 'post:post-author', 'related', 'And related-list.' ),
			array( 'Previous / next with post titles / hidden', 'post:post-author', 'post-nav-titles', 'And no-post-nav.' ),
			array( 'Comments switched off', 'post:post-comments', 'no-comments' ),
		),

		'Premium content' => array(
			array( 'Shortcodes: social, year, breadcrumbs, video (with and without opt-in), cart items', 'post:page-shortcodes', 'social' ),
			array( 'Social icons: brand / filled / grey', 'post:page-shortcodes', 'social-brand', 'And social-filled, social-grey.' ),
			array( 'Custom Sections in hooks (after header, before content, sidebar, hidden on phones, visitors only)', 'post:page-sections', '' ),
			array( 'Custom Sections replacing header and footer', 'post:page-section-header', '' ),
			array( 'Mega menu (4 columns, headlines, image in a description)', '', 'test-menu', 'Hover "Mega menu".' ),
		),

		'WooCommerce' => array(
			array( 'Shop: sale badges, out of stock, images with hover flip, placeholders, Filter button, Quick View', 'shop/', '' ),
			array( 'Shop as a list', 'shop/', 'shop-list' ),
			array( 'Shop with sidebar', 'shop/', 'shop-sidebar' ),
			array( 'Shop with every part (rating, excerpt)', 'shop/', 'shop-all-parts' ),
			array( 'Sale badge square, inside the image', 'shop/', 'sale-inside' ),
			array( 'Infinite scroll (Premium)', 'shop/', 'shop-infinite' ),
			array( 'Without the Filter button', 'shop/', 'no-filter' ),
			array( 'Category archive', 'product-category/clothing/', '' ),
			array( 'Variable product with gallery, reviews, upsells, related', 'product/hoodie/', '' ),
			array( 'Grouped product', 'product/logo-collection/', '' ),
			array( 'External product', 'product/wordpress-pennant/', '' ),
			array( 'Product page: image right, separator, modern tabs', 'product/hoodie/', 'product-right' ),
			array( 'Product page with sidebar', 'product/hoodie/', 'shop-sidebar' ),
			array( 'Quantity without + / -', 'product/hoodie/', 'no-qty-buttons' ),
			array( 'Add to cart without reloading', 'product/beanie/', 'ajax-cart' ),
			array( 'Cart (blocks) with cross-sells / classic cart', 'cart/', '', 'And /classic-cart/.' ),
			array( 'Checkout (blocks) / classic checkout', 'checkout/', '', 'And /classic-checkout/.' ),
			array( 'Classic checkout side by side', 'classic-checkout/', 'checkout-side' ),
			array( 'Checkout without header (Premium)', 'checkout/', 'distraction-free' ),
			array( 'My Account', 'my-account/', '' ),
			array( 'Header cart: bag icon with label (Premium)', 'shop/', 'cart-label' ),
			array( 'Header cart opens after adding (Premium)', 'shop/', 'cart-popup' ),
			array( 'Woo blocks on a page', 'woo-blocks/', '' ),
		),

		'Easy Digital Downloads' => array(
			array( 'Downloads archive with purchase buttons', 'downloads/', '' ),
			array( 'Single download', 'downloads/plugin-license/', '' ),
			array( 'Downloads grid / list (shortcodes)', 'downloads-grid/', '', 'And /downloads-list/.' ),
			array( 'Buy buttons', 'buy-buttons/', '' ),
			array( 'Checkout, empty and with items', 'checkout-2/', '' ),
			array( 'Login, register, profile, order history', 'login/', '' ),
			array( 'Downloads with sidebar left', 'downloads/', 'edd-sidebar' ),
		),

		'LifterLMS' => array(
			array( 'Course catalog, two pages', 'courses/', 'logged-out' ),
			array( 'Course catalog, as a student', 'courses/', 'student' ),
			array( 'Course catalog, page 2', 'courses/page/2/', 'logged-out' ),
			array( 'Course category', 'course-category/design/', 'logged-out' ),
			array( 'Membership catalog', 'memberships/', 'logged-out' ),
			array( 'Course, classic layout: prices, instructors, syllabus, reviews', 'post:llms-course', 'logged-out' ),
			array( 'Course, as a student halfway through (sidebar, progress, review form)', 'post:llms-course', 'student' ),
			array( 'Course in the block layout', 'post:llms-course-blocks', 'logged-out' ),
			array( 'Course in the block layout, as a student', 'post:llms-course-blocks', 'student' ),
			array( 'Finished course', 'post:llms-course-done', 'student' ),
			array( 'Free course (one-click enrollment)', 'post:llms-course-free', 'student' ),
			array( 'Course that is full', 'post:llms-course-full', 'student' ),
			array( 'Course that starts later', 'post:llms-course-future', 'student' ),
			array( 'Course with enrollment closed', 'post:llms-course-closed', 'student' ),
			array( 'Course with a prerequisite', 'post:llms-course-prerequisite', 'student' ),
			array( 'Course without image, price or lessons, long title', 'post:llms-course-empty', 'logged-out' ),
			array( 'Lesson', 'post:llms-lesson-1', 'student' ),
			array( 'Lesson not finished yet (image, excerpt, favorite)', 'post:llms-lesson-image', 'student' ),
			array( 'Lesson in the block layout', 'post:llms-blocks-lesson-2', 'student' ),
			array( 'Free lesson, as a visitor', 'post:llms-lesson-free', 'logged-out' ),
			array( 'Locked lesson (leads visitors to the course, with a notice)', 'post:llms-lesson-image', 'logged-out' ),
			array( 'Lesson available later (leads to the course, with a notice)', 'post:llms-lesson-drip', 'student' ),
			array( 'Lesson with a prerequisite (leads to that lesson)', 'post:llms-lesson-prerequisite', 'student' ),
			array( 'Lesson with quiz', 'post:llms-lesson-2', 'student' ),
			array( 'Quiz: start page, attempts (click "Start Quiz" for the questions)', 'post:llms-quiz', 'student' ),
			array( 'Quiz results: passed', 'llms:attempt-pass', 'student' ),
			array( 'Quiz results: failed', 'llms:attempt-fail', 'student' ),
			array( 'Membership', 'post:llms-membership', 'logged-out' ),
			array( 'Membership in the block layout, as a member', 'post:llms-membership-gold', 'student' ),
			array( 'Page for members only (leads visitors to the membership, with a notice)', 'post:llms-page-members', 'logged-out' ),
			array( 'Checkout: one payment', 'llms:plan-single', 'logged-out', 'Coupon: TEST10' ),
			array( 'Checkout: monthly with trial, sale price', 'llms:plan-monthly', 'logged-out' ),
			array( 'Checkout, as a student (billing filled in)', 'llms:plan-membership', 'student' ),
			array( 'Checkout: free plan', 'llms:plan-free', 'logged-out' ),
			array( 'Checkout without a plan', 'purchase/', 'logged-out' ),
			array( 'Login', 'dashboard/', 'logged-out' ),
			array( 'Login and registration', 'dashboard/', 'logged-out+llms-register' ),
			array( 'Lost password', 'dashboard/lost-password/', 'logged-out' ),
			array( 'Student dashboard', 'dashboard/', 'student' ),
			array( 'Dashboard: courses', 'dashboard/my-courses/', 'student' ),
			array( 'Dashboard: grades', 'dashboard/my-grades/', 'student' ),
			array( 'Dashboard: grades of one course', 'llms:grades', 'student' ),
			array( 'Dashboard: memberships', 'dashboard/my-memberships/', 'student' ),
			array( 'Dashboard: achievements', 'dashboard/my-achievements/', 'student' ),
			array( 'Dashboard: certificates', 'dashboard/my-certificates/', 'student' ),
			array( 'Dashboard: favorites', 'dashboard/my-favorites/', 'student' ),
			array( 'Dashboard: notifications', 'dashboard/notifications/', 'student' ),
			array( 'Dashboard: account', 'dashboard/edit-account/', 'student' ),
			array( 'Dashboard: redeem a voucher', 'dashboard/redeem-voucher/', 'student' ),
			array( 'Dashboard: orders', 'dashboard/orders/', 'student' ),
			array( 'Dashboard: one order (one payment)', 'llms:order-single', 'student' ),
			array( 'Dashboard: one order (monthly)', 'llms:order-recurring', 'student' ),
			array( 'Certificate', 'post:llms-my-certificate', 'student' ),
			array( 'Certificate, as a visitor', 'post:llms-my-certificate', 'logged-out' ),
			array( 'Shortcodes, as a visitor', 'post:llms-page-shortcodes', 'logged-out' ),
			array( 'Shortcodes, as a student', 'post:llms-page-shortcodes', 'student' ),
			array( 'Registration form', 'post:llms-page-register', 'logged-out' ),
		),

		'Environment and performance' => array(
			array( 'Right-to-left', '', 'rtl' ),
			array( 'As visitors see it (no admin bar)', '', 'no-admin-bar' ),
			array( 'SVG icons instead of the icon font (Premium)', '', 'svg-icons' ),
			array( 'Customizer CSS as a file (Premium)', '', 'css-file' ),
			array( 'No WooCommerce files outside the shop (Premium)', 'blog/', 'no-woo-elsewhere' ),
			array( 'Every page full width without title (Premium Theme Settings)', 'post:page-sidebar-right', 'full-width-pages' ),
			array( 'Custom breakpoints 600 / 900 / 1100 (Premium Theme Settings)', '', 'breakpoints', 'Resize the window: the menu, grids and footer switch at these widths.' ),
		),
	);

}

/**
 * LifterLMS addresses with an ID in them: a plan's checkout, quiz results, an order, the grades of a course.
 *
 * @param string $what plan-<key>, attempt-pass, attempt-fail, order-<key> or grades.
 *
 * @return string The URL, or the home page if it isn't there.
 */
function pbf_test_index_llms_url( $what ) {

	$find = function ( $key, $type ) {
		$found = get_posts(
			array(
				'post_type'   => $type,
				'post_status' => array_values( get_post_stati() ),
				'meta_key'    => '_pbf_test', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => 'llms-' . $key, // phpcs:ignore WordPress.DB.SlowDBQuery
				'numberposts' => 1,
			)
		);
		return $found ? $found[0]->ID : 0;
	};

	$url = '';

	if ( ! function_exists( 'llms_get_post' ) ) {
		return home_url( '/' );
	}

	if ( 0 === strpos( $what, 'plan-' ) ) {
		$id  = $find( $what, 'llms_access_plan' );
		$url = $id ? add_query_arg( 'plan', $id, llms_get_page_url( 'checkout' ) ) : '';
	} elseif ( 0 === strpos( $what, 'order-' ) ) {
		$id  = $find( $what, 'llms_order' );
		$url = $id ? llms_get_post( $id )->get_view_link() : '';
	} elseif ( 0 === strpos( $what, 'attempt-' ) ) {
		$user  = get_user_by( 'login', 'pbf-test-student' );
		$query = new LLMS_Query_Quiz_Attempt(
			array(
				'student_id' => $user ? $user->ID : 0,
				'quiz_id'    => $find( 'quiz', 'llms_quiz' ),
				'status'     => substr( $what, 8 ),
				'per_page'   => 1,
			)
		);
		$list  = $query->get_attempts();
		$url   = $list ? $list[0]->get_permalink() : '';
	} elseif ( 'grades' === $what ) {
		$course = get_post( $find( 'course', 'course' ) );
		$url    = $course ? home_url( '/dashboard/my-grades/' . $course->post_name . '/' ) : '';
	}

	return $url ? $url : home_url( '/' );

}

/**
 * Resolve where an entry points to.
 *
 * @param string $where    Path, "post:<marker>", "llms:<what>" or "".
 * @param string $switches Switches ("a+b").
 *
 * @return string The URL.
 */
function pbf_test_index_url( $where, $switches ) {

	if ( 0 === strpos( $where, 'post:' ) ) {
		$found = get_posts(
			array(
				'post_type'      => array_values( get_post_types() ),
				'post_status'    => array( 'publish', 'private' ),
				'meta_key'       => '_pbf_test', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => substr( $where, 5 ), // phpcs:ignore WordPress.DB.SlowDBQuery
				'posts_per_page' => 1,
			)
		);
		$url   = $found ? get_permalink( $found[0] ) : home_url( '/' );
	} elseif ( 0 === strpos( $where, 'llms:' ) ) {
		$url = pbf_test_index_llms_url( substr( $where, 5 ) );
	} else {
		$url = home_url( '/' . $where );
	}

	return add_query_arg( 'pbf', $switches ? rawurlencode( $switches ) : 'off', $url );

}

/**
 * The [pbf_test_index] shortcode.
 *
 * @return string The index.
 */
function pbf_test_index_shortcode() {

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return '';
	}

	ob_start();
	?>
	<div class="pbf-test-index">

		<header class="pbf-test-index-intro">
			<h1>Test Index</h1>
			<p>Every core feature of Page Builder Framework and the Premium Add-On, each linked to a page that shows it. Links with a switch show a setting <strong>for viewing only</strong>: nothing is saved, the switch stays on while you click around (the dark bar at the bottom left says which), and "Turn off" or <code>?pbf=off</code> ends it. Switches combine with <code>+</code>, e.g. <code>?pbf=sticky+off-canvas+rtl</code>. Plain links turn all switches off.</p>
			<p>How to use it for a check: <code>docs/TESTING.md</code> in the theme. The content is made by <code>bin/test-site/build-content.php</code>.</p>
		</header>

		<nav class="pbf-test-index-toc" aria-label="Sections">
			<?php foreach ( array_keys( pbf_test_index_entries() ) as $i => $group ) : ?>
				<a href="#pbf-group-<?php echo (int) $i; ?>"><?php echo esc_html( $group ); ?></a>
			<?php endforeach; ?>
			<a href="#pbf-switches">All switches</a>
		</nav>

		<?php foreach ( array_values( pbf_test_index_entries() ) as $i => $entries ) : ?>
			<section id="pbf-group-<?php echo (int) $i; ?>" class="pbf-test-index-group">
				<h2><?php echo esc_html( array_keys( pbf_test_index_entries() )[ $i ] ); ?></h2>
				<ul>
					<?php foreach ( $entries as $entry ) : ?>
						<li>
							<a href="<?php echo esc_url( pbf_test_index_url( $entry[1], $entry[2] ) ); ?>"><?php echo esc_html( $entry[0] ); ?></a>
							<?php if ( $entry[2] ) : ?>
								<span class="pbf-test-index-switch"><?php echo esc_html( $entry[2] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $entry[3] ) ) : ?>
								<span class="pbf-test-index-note"><?php echo esc_html( $entry[3] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>

		<section id="pbf-switches" class="pbf-test-index-group pbf-test-index-switches">
			<h2>All switches</h2>
			<?php foreach ( pbf_test_switches() as $group => $switches ) : ?>
				<h3><?php echo esc_html( $group ); ?></h3>
				<table>
					<tbody>
						<?php foreach ( $switches as $key => $switch ) : ?>
							<tr>
								<td><a class="pbf-test-index-switch" href="<?php echo esc_url( add_query_arg( 'pbf', $key, home_url( '/' ) ) ); ?>"><?php echo esc_html( $key ); ?></a></td>
								<td><?php echo esc_html( $switch['label'] ); ?><?php echo ! empty( $switch['premium'] ) ? ' <em>(Premium)</em>' : ''; ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endforeach; ?>
		</section>

	</div>
	<style>
		.pbf-test-index { max-width: 1100px; margin: 0 auto; padding: 40px 20px 80px; }
		.pbf-test-index-intro p { max-width: 760px; }
		.pbf-test-index-toc { display: flex; flex-wrap: wrap; gap: 8px; margin: 24px 0 40px; }
		.pbf-test-index-toc a { padding: 6px 12px; font-size: 14px; text-decoration: none; background: var(--base-color-alt, #f1f5f9); border-radius: 4px; }
		.pbf-test-index-toc a:hover { background: var(--base-color, #e2e8f0); }
		.pbf-test-index-group { margin-bottom: 40px; }
		.pbf-test-index-group ul { margin: 0; padding: 0; list-style: none; columns: 2 420px; column-gap: 40px; }
		.pbf-test-index-group li { break-inside: avoid; padding: 7px 0; border-bottom: 1px solid var(--base-color, #e2e8f0); }
		.pbf-test-index-switch { display: inline-block; margin-left: 6px; padding: 0 7px; font: 12px/1.6 ui-monospace, Consolas, monospace; color: #1e3a8a; background: #dbeafe; border-radius: 10px; text-decoration: none; }
		.pbf-test-index-note { display: block; font-size: 13px; opacity: .7; }
		.pbf-test-index-switches table { width: 100%; margin-bottom: 24px; }
		.pbf-test-index-switches td:first-child { width: 200px; }
	</style>
	<?php

	return ob_get_clean();

}
add_shortcode( 'pbf_test_index', 'pbf_test_index_shortcode' );
