<?php
/**
 * Dynamic LifterLMS CSS.
 *
 * Holds Customizer LifterLMS CSS styles.
 * Currently used to dynamically override LifterLMS core colors.
 *
 * @package Page Builder Framework
 * @subpackage Integration/LifterLMS
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

/**
 * Print the LifterLMS color overrides (CSS) from the Customizer accent colors.
 */
function wpbf_do_lifterlms_customizer_css() {

	$accent_color     = wpbf_mod( 'page_accent_color' );
	$accent_color_alt = wpbf_mod( 'page_accent_color_alt' );

	$primary = '#2563eb' === $accent_color ? 'var(--accent-color)' : $accent_color;
	$action  = '#2563eb' === $accent_color ? 'var(--accent-color)' : $accent_color;
	$accent  = '#2563eb' === $accent_color ? 'var(--accent-color)' : $accent_color;

	if ( $primary ) {

		$primary_dark  = '#3b82f6' === $accent_color_alt ? 'var(--accent-color-alt)' : $accent_color_alt;
		$primary_light = '#3b82f6' === $accent_color_alt ? 'var(--accent-color-alt)' : $accent_color_alt;
		$primary_text  = '#fff';

		?>

		/* Primary */

		/* Primary buttons */
		.llms-button-primary {
			background: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $primary_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-button-primary:hover,
		.llms-button-primary.clicked {
			background: <?php echo $primary_light; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $primary_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-button-primary:focus,
		.llms-button-primary:active {
			background: <?php echo $primary_light; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $primary_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Pricing tables */
		.llms-access-plan-title,
		.llms-access-plan .stamp {
			background: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $primary_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-access-plan.featured .llms-access-plan-featured {
			background: <?php echo $primary_light; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $primary_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-access-plan.featured .llms-access-plan-content,
		.llms-access-plan.featured .llms-access-plan-footer {
			border-left-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			border-right-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-access-plan.featured .llms-access-plan-footer {
			border-bottom-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Notices */
		.llms-notice {
			border-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			background: color-mix(in srgb, <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?> 30%, transparent);
		}

		/* Notifications */
		.llms-notification {
			border-top-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Instructors */
		.llms-instructor-info .llms-instructors .llms-author {
			border-top-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		.llms-instructor-info .llms-instructors .llms-author .avatar {
			background: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			border-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Advanced quizzes */
		.llms-quiz-ui input.llms-aq-blank {
			color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-quiz-ui input.llms-aq-blank:focus,
		.llms-quiz-ui input.llms-aq-blank:valid {
			border-bottom-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-quiz-ui .llms-aq-uploader.dragover {
			border-color: <?php echo $primary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		<?php
	} if ( $action ) {

		$action_dark  = '#3b82f6' === $accent_color_alt ? 'var(--accent-color-alt)' : $accent_color_alt;
		$action_light = '#3b82f6' === $accent_color_alt ? 'var(--accent-color-alt)' : $accent_color_alt;
		$action_text  = '#fff';

		?>

		/* Action */

		/* Action buttons */
		.llms-button-action {
			background: <?php echo $action; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $action_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-button-action:hover,
		.llms-button-action.clicked {
			background: <?php echo $action_light; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $action_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-button-action:focus,
		.llms-button-action:active {
			background: <?php echo $action_light; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
			color: <?php echo $action_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Pricing tables */
		.llms-access-plan-restrictions a {
			color: <?php echo $action; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-access-plan-restrictions a:hover {
			color: <?php echo $action_dark; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

	<?php } if ( $accent ) { ?>

		/* Accent */

		/* Progress bar */
		.llms-progress .progress-bar-complete {
			background-color: <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Icons */
		.llms-widget-syllabus .lesson-complete-placeholder.done,
		.llms-widget-syllabus .llms-lesson-complete.done,
		.llms-lesson-preview.is-complete .llms-lesson-complete,
		.llms-lesson-preview.is-free .llms-lesson-complete {
			color: <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-lesson-preview .llms-icon-free {
			background: <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Quizzes */
		.llms-question-wrapper ol.llms-question-choices li.llms-choice input:checked+.llms-marker {
			background: <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		/* Advanced quizzes */
		.llms-quiz-ui .llms-aq-scale .llms-aq-scale-range .llms-aq-scale-radio input[type="radio"]:checked + .llms-aq-scale-button {
			background: <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-quiz-ui ol.llms-question-choices.llms-aq-reorder-list.dragging {
			box-shadow: 0 0 0 3px <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-quiz-ui ol.llms-question-choices.llms-aq-reorder-list .llms-aq-reorder-item.llms-aq-placeholder {
			border-color: <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}
		.llms-quiz-ui ol.llms-question-choices.llms-aq-reorder-list .llms-aq-reorder-item.llms-aq-placeholder:last-child {
				border-bottom-color: <?php echo $accent; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS color value. ?>;
		}

		<?php
	}

}
add_action( 'wpbf_after_customizer_css', 'wpbf_do_lifterlms_customizer_css', 10 );
