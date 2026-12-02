<?php
/**
 * Theme BFCM notice template.
 *
 * @package Page Builder Framework
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

$bfcm_url = 'https://wp-pagebuilderframework.com/pricing/?utm_source=repository&utm_medium=bfcm_banner&utm_campaign=wpbf';
?>

<div class="notice notice-info wpbf-bfcm-notice is-dismissible">
	<div class="notice-body">
		<div class="notice-icon">
			<img src="<?php echo esc_url( WPBF_THEME_URI ); ?>/img/page-builder-framework-logo-blue.png" alt="Page Builder Framework Logo">
		</div>
		<div class="notice-content">
			<h2>
				<?php esc_html_e( '💸 Up to 25% Off Page Builder Framework Premium - Black Friday Sale!', 'page-builder-framework' ); ?>
			</h2>
			<p>
				<?php echo wp_kses( __( 'Upgrade to the <strong>Premium Add-On</strong> for Page Builder Framework, today & get up to 25% off!', 'page-builder-framework' ), array( 'strong' => array() ) ); ?>
			</p>
			<p>
				<?php esc_html_e( 'But hurry up, the deal will expire soon!', 'page-builder-framework' ); ?><br>
				<em><?php esc_html_e( 'All prices are reduced. No coupon code required.', 'page-builder-framework' ); ?></em>
			</p>
			<p>
				<a target="_blank" href="<?php echo esc_url( $bfcm_url ); ?>" class="button button-large button-primary">
					<?php esc_html_e( 'Learn more', 'page-builder-framework' ); ?>
				</a>
				<small style="margin-inline-start: 10px;"><?php esc_html_e( '*Only Administrators will see this message.', 'page-builder-framework' ); ?></small>
			</p>
		</div>
	</div>
</div>
