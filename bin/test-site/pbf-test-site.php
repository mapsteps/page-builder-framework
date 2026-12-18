<?php
/**
 * Test site (pbfredo.local): settings switches, the switch bar and the Test Index page.
 *
 * Dev only, never shipped (bin/ is in .distignore). Loaded by the must-use plugin
 * wp-content/mu-plugins/pbf-test-site.php on the test site (see README.md next to this file).
 *
 * - ?pbf=sticky+off-canvas turns switches on (remembered in a cookie while browsing), ?pbf=off turns them off.
 * - Switches only filter settings for the current visitor: nothing is saved, the stored Customizer CSS is bypassed.
 * - [pbf_test_index] prints the Test Index (every feature, linked to the page and switch that shows it).
 *
 * @package Page Builder Framework
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

require_once __DIR__ . '/switches.php';
require_once __DIR__ . '/test-index.php';

/**
 * The switches turned on for this request.
 *
 * @return array Switch key => switch.
 */
function pbf_test_active_switches() {

	static $active = null;

	if ( null !== $active ) {
		return $active;
	}

	$active = array();
	$value  = '';

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only view switch on a local test site.
	if ( isset( $_GET['pbf'] ) ) {
		$value = sanitize_text_field( wp_unslash( $_GET['pbf'] ) );
	} elseif ( isset( $_COOKIE['pbf_switch'] ) ) {
		$value = sanitize_text_field( wp_unslash( $_COOKIE['pbf_switch'] ) );
	}
	// phpcs:enable

	// "+" arrives as a space in query strings.
	$keys     = array_filter( preg_split( '/[\s+,]+/', strtolower( $value ) ) );
	$switches = pbf_test_switches_flat();

	foreach ( $keys as $key ) {
		if ( isset( $switches[ $key ] ) ) {
			$active[ $key ] = $switches[ $key ];
		}
	}

	return $active;

}

/**
 * Remember the switches in a cookie (?pbf=off forgets them).
 */
function pbf_test_remember_switches() {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only view switch on a local test site.
	if ( ! isset( $_GET['pbf'] ) || headers_sent() ) {
		return;
	}

	$active = array_keys( pbf_test_active_switches() );

	if ( empty( $active ) ) {
		setcookie( 'pbf_switch', '', time() - HOUR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/' );
		unset( $_COOKIE['pbf_switch'] );
		return;
	}

	setcookie( 'pbf_switch', implode( '+', $active ), 0, COOKIEPATH ? COOKIEPATH : '/' );

}
add_action( 'init', 'pbf_test_remember_switches', 1 );

/**
 * Whether this request is for the Test Index page.
 *
 * @return bool
 */
function pbf_test_is_index() {

	$uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

	return '/test-index' === untrailingslashit( (string) wp_parse_url( $uri, PHP_URL_PATH ) );

}

/**
 * The Test Index is private: logged out, show the login instead of a 404.
 */
function pbf_test_index_login() {

	if ( is_404() && pbf_test_is_index() && ! is_user_logged_in() ) {
		// WordPress's own login: EDD's login page (wp_login_url()) doesn't lead back here.
		wp_safe_redirect( add_query_arg( 'redirect_to', rawurlencode( home_url( '/test-index/' ) ), site_url( 'wp-login.php' ) ) );
		exit;
	}

}
add_action( 'template_redirect', 'pbf_test_index_login', 1 );

/**
 * Apply the active switches. Runs while must-use plugins load, so Premium's settings (read when it loads) see them.
 */
function pbf_test_apply_switches() {

	// Never in the admin or the Customizer: whatever is saved there must be the real settings.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks whether the Customizer is loading.
	if ( ( is_admin() && ! wp_doing_ajax() ) || isset( $_REQUEST['wp_customize'] ) || isset( $_REQUEST['customize_changeset_uuid'] ) ) {
		return;
	}

	$active = pbf_test_active_switches();

	if ( empty( $active ) ) {
		return;
	}

	// Never store CSS made with switched values.
	add_filter( 'wpbf_cache_customizer_css', '__return_false' );

	$mods     = array();
	$settings = array();

	foreach ( $active as $switch ) {

		if ( ! empty( $switch['mods'] ) ) {
			$mods = array_merge( $mods, $switch['mods'] );
		}

		if ( ! empty( $switch['settings'] ) ) {
			$settings = array_merge_recursive( $settings, $switch['settings'] );
		}

		if ( ! empty( $switch['rtl'] ) ) {
			add_action( 'init', 'pbf_test_rtl', 0 );
		}

		if ( isset( $switch['admin_bar'] ) && ! $switch['admin_bar'] ) {
			add_filter( 'show_admin_bar', '__return_false' );
		}

		// Never on the Test Index: it's private, so seen as someone else it would be a 404.
		if ( isset( $switch['user'] ) && ! pbf_test_is_index() ) {
			$login = $switch['user'];
			add_filter(
				'determine_current_user',
				function () use ( $login ) {
					$user = $login ? get_user_by( 'login', $login ) : false;
					// Only the student test account (the role, not has_cap(): plugins ask for the current user in there).
					return $user && array( 'student' ) === array_values( $user->roles ) ? $user->ID : 0;
				},
				999
			);
		}

		if ( ! empty( $switch['remove'] ) ) {
			$remove = $switch['remove'];
			add_action(
				'wp_loaded',
				function () use ( $remove ) {
					foreach ( $remove as $hook ) {
						remove_action( $hook[0], $hook[1], $hook[2] );
					}
				}
			);
		}

		if ( ! empty( $switch['menus'] ) ) {
			$menus = $switch['menus'];
			add_filter(
				'theme_mod_nav_menu_locations',
				function ( $locations ) use ( $menus ) {
					$locations = is_array( $locations ) ? $locations : array();
					foreach ( $menus as $location => $menu_slug ) {
						$menu = wp_get_nav_menu_object( $menu_slug );
						if ( $menu ) {
							$locations[ $location ] = $menu->term_id;
						}
					}
					return $locations;
				},
				99
			);
		}

		if ( ! empty( $switch['options'] ) ) {
			foreach ( $switch['options'] as $option => $value ) {
				add_filter(
					'pre_option_' . $option,
					function () use ( $value ) {
						return $value;
					},
					99
				);
			}
		}
	}

	// Social icons need a link per network.
	if ( isset( $mods['social_sortable'] ) ) {
		foreach ( $mods['social_sortable'] as $network ) {
			$mods[ $network . '_link' ] = 'email' === $network ? 'hello@example.com' : 'https://example.com/' . $network;
		}
	}

	foreach ( $mods as $mod => $value ) {
		add_filter(
			'theme_mod_' . $mod,
			function () use ( $value ) {
				return $value;
			},
			99
		);
	}

	if ( $settings ) {
		$merge = function ( $saved ) use ( $settings ) {
			$saved = is_array( $saved ) ? $saved : array();
			foreach ( $settings as $key => $value ) {
				$saved[ $key ] = isset( $saved[ $key ] ) && is_array( $saved[ $key ] ) && is_array( $value ) ? array_values( array_unique( array_merge( $saved[ $key ], $value ) ) ) : $value;
			}
			return $saved;
		};
		add_filter( 'option_wpbf_settings', $merge, 99 );
		add_filter( 'default_option_wpbf_settings', $merge, 99 );
	}

}
pbf_test_apply_switches();

/**
 * Right-to-left for this request (WooCommerce's right-to-left styles need the styles' direction too).
 */
function pbf_test_rtl() {

	$GLOBALS['wp_locale']->text_direction = 'rtl';
	wp_styles()->text_direction           = 'rtl';

}

/**
 * The switch bar: which switches are on, with links to turn them off and to the Test Index.
 */
function pbf_test_switch_bar() {

	$active = pbf_test_active_switches();

	// Also while a switch shows the site as someone else, or there'd be no way back.
	if ( is_admin() || is_customize_preview() || ( ! current_user_can( 'edit_theme_options' ) && ! array_filter( array_column( $active, 'user' ), 'is_string' ) ) ) {
		return;
	}

	$index = get_page_by_path( 'test-index' );
	?>
	<div class="pbf-test-bar" role="region" aria-label="Test switches">
		<?php if ( $active ) : ?>
			<span class="pbf-test-bar-label">Switches on:</span>
			<?php foreach ( $active as $key => $switch ) : ?>
				<span class="pbf-test-bar-switch" title="<?php echo esc_attr( $switch['label'] ); ?>"><?php echo esc_html( $key ); ?></span>
			<?php endforeach; ?>
			<a class="pbf-test-bar-link" href="<?php echo esc_url( add_query_arg( 'pbf', 'off' ) ); ?>">Turn off</a>
		<?php else : ?>
			<span class="pbf-test-bar-label">No switches on</span>
		<?php endif; ?>
		<?php if ( $index ) : ?>
			<a class="pbf-test-bar-link" href="<?php echo esc_url( add_query_arg( 'pbf', 'off', get_permalink( $index ) ) ); ?>">Test Index</a>
		<?php endif; ?>
	</div>
	<style>
		.pbf-test-bar { position: fixed; z-index: 100001; left: 12px; bottom: 12px; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; max-width: calc(100vw - 24px); padding: 6px 8px; font: 12px/1.4 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #fff; background: rgba(15, 23, 42, .92); border-radius: 6px; box-shadow: 0 4px 16px rgba(0, 0, 0, .25); direction: ltr; }
		.pbf-test-bar-switch { padding: 1px 7px; background: #2563eb; border-radius: 10px; }
		.pbf-test-bar-link, .pbf-test-bar-link:visited { color: #93c5fd; text-decoration: underline; }
		.pbf-test-bar-link:hover { color: #fff; }
		@media print { .pbf-test-bar { display: none; } }
	</style>
	<?php

}
add_action( 'wp_footer', 'pbf_test_switch_bar', 999 );
