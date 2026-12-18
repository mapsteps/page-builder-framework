<?php
/**
 * Test site: the LifterLMS part of the test content (dev only, never shipped).
 *
 * Loaded by build-content.php (uses its helpers, images and texts). Safe to run again: everything is marked with
 * _pbf_test and updated in place; enrollments, quiz attempts, orders and awards are only made once.
 *
 * Unlike the rest of the test content it saves a few LifterLMS options: LifterLMS needs its four pages (catalogs,
 * checkout, dashboard) and one payment method (Manual) before it shows anything there.
 *
 * @package Page Builder Framework
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );

// No mails for the test student's enrollments, orders and awards.
add_filter( 'pre_wp_mail', '__return_false' );

/*
 * LifterLMS's own pages, and the Manual payment method for paid plans.
 */

require_once LLMS_PLUGIN_DIR . 'includes/admin/llms.functions.admin.php';

foreach ( LLMS_Install::get_pages() as $llms_page ) {
	$llms_page_id = llms_create_page( $llms_page['slug'], $llms_page['title'], $llms_page['content'], $llms_page['option'] );
	update_post_meta( $llms_page_id, '_pbf_test', 'llms-page-' . $llms_page['slug'] );
}

$llms_manual = llms()->payment_gateways()->get_gateway_by_id( 'manual' );
update_option( $llms_manual->get_option_name( 'enabled' ), 'yes' );

/*
 * The student (no login: random password, seen with the "student" switch).
 */

$student_user = get_user_by( 'login', 'pbf-test-student' );
$student_id   = $student_user ? $student_user->ID : wp_insert_user(
	array(
		'user_login'   => 'pbf-test-student',
		'user_pass'    => wp_generate_password( 32 ),
		'user_email'   => 'pbf-test-student@example.com',
		'display_name' => 'Sam Student',
		'first_name'   => 'Sam',
		'last_name'    => 'Student',
		'role'         => 'student',
	)
);
foreach ( array(
	'_pbf_test'              => 'student',
	'llms_billing_address_1' => '1 Example Street',
	'llms_billing_city'      => 'Springfield',
	'llms_billing_state'     => 'CA',
	'llms_billing_zip'       => '90210',
	'llms_billing_country'   => 'US',
) as $meta_key => $value ) {
	update_user_meta( $student_id, $meta_key, $value );
}
$student = llms_get_student( $student_id );

/**
 * Create or update a course or membership.
 *
 * @param string $key   The marker.
 * @param string $type  course or llms_membership.
 * @param array  $post  Post fields.
 * @param array  $props LifterLMS properties (without the _llms_ prefix).
 * @param int    $image Featured image, 0 for none.
 * @param array  $terms Taxonomy => term names.
 *
 * @return int The post ID.
 */
function pbf_llms_product( $key, $type, $post, $props = array(), $image = 0, $terms = array() ) {

	$id    = pbf_post( $key, array( 'post_type' => $type ) + $post );
	$model = llms_get_post( $id );

	foreach ( $props as $prop => $value ) {
		$model->set( $prop, $value );
	}

	if ( $image ) {
		set_post_thumbnail( $id, $image );
	} else {
		delete_post_thumbnail( $id );
	}

	foreach ( $terms as $taxonomy => $names ) {
		$ids = array();
		foreach ( $names as $name ) {
			$ids[] = pbf_term( $name, $taxonomy );
		}
		wp_set_object_terms( $id, $ids, $taxonomy );
	}

	return $id;

}

/**
 * Create an access plan (once).
 *
 * @param string $key   The marker.
 * @param array  $props Plan properties.
 *
 * @return int The plan ID.
 */
function pbf_llms_plan( $key, $props ) {

	$id = pbf_find( $key, 'llms_access_plan' );

	if ( $id ) {
		return $id;
	}

	$plan = llms_insert_access_plan( $props );

	if ( is_wp_error( $plan ) ) {
		pbf_log( 'LifterLMS plan ' . $key . ': ' . $plan->get_error_message() );
		return 0;
	}

	update_post_meta( $plan->get( 'id' ), '_pbf_test', $key );

	return $plan->get( 'id' );

}

/**
 * Create or update a section.
 *
 * @param string $key       The marker.
 * @param int    $course_id The course.
 * @param string $title     The title.
 * @param int    $order     The order.
 *
 * @return int The section ID.
 */
function pbf_llms_section( $key, $course_id, $title, $order ) {

	$id = pbf_post(
		$key,
		array(
			'post_type'  => 'section',
			'post_title' => $title,
		)
	);

	$section = llms_get_post( $id );
	$section->set( 'parent_course', $course_id );
	$section->set( 'order', $order );

	return $id;

}

/**
 * Create or update a lesson.
 *
 * @param string $key     The marker.
 * @param array  $place   Course ID, section ID, order in the section.
 * @param string $title   The title.
 * @param string $content The content.
 * @param array  $props   LifterLMS properties.
 *
 * @return int The lesson ID.
 */
function pbf_llms_lesson( $key, $place, $title, $content, $props = array() ) {

	$id = pbf_post(
		$key,
		array(
			'post_type'    => 'lesson',
			'post_title'   => $title,
			'post_content' => $content,
		)
	);

	$lesson = llms_get_post( $id );
	$props += array(
		'parent_course'  => $place[0],
		'parent_section' => $place[1],
		'order'          => $place[2],
	);
	foreach ( $props as $prop => $value ) {
		$lesson->set( $prop, $value );
	}

	return $id;

}

/**
 * Image data the way LifterLMS stores it for questions and answers.
 *
 * @param int $id The attachment.
 *
 * @return array The data.
 */
function pbf_llms_picture( $id ) {

	return array(
		'id'  => $id,
		'src' => wp_get_attachment_url( $id ),
	);

}

$llms_excerpt = 'A short course description, as the catalog shows it.';
$llms_perks   = '<ul><li>Every lesson</li><li>The quiz</li><li>A certificate</li></ul>';

// LifterLMS's block layout, as the block editor puts it into every new course and lesson.
$llms_course_blocks = '<!-- wp:llms/course-information /--><!-- wp:llms/instructors /--><!-- wp:llms/pricing-table /--><!-- wp:llms/course-progress /--><!-- wp:llms/course-continue-button --><div class="wp-block-llms-course-continue-button" style="text-align:center">[lifterlms_course_continue_button]</div><!-- /wp:llms/course-continue-button --><!-- wp:llms/course-syllabus /-->';
$llms_lesson_blocks = '<!-- wp:llms/lesson-progression /--><!-- wp:llms/lesson-navigation /-->';

$llms_instructors = array(
	array(
		'id'         => 1,
		'name'       => get_userdata( 1 )->display_name,
		'label'      => 'Author',
		'visibility' => 'visible',
	),
	array(
		'id'         => $author_id,
		'name'       => 'Alex Writer',
		'label'      => 'Co-Author',
		'visibility' => 'visible',
	),
);

/*
 * The test course: LifterLMS's classic layout (no blocks), every kind of lesson and price. The student is halfway.
 */

$course_id = pbf_llms_product(
	'llms-course',
	'course',
	array(
		'post_title'   => 'Test course',
		'post_content' => $para,
		'post_excerpt' => $llms_excerpt,
		'menu_order'   => 1,
	),
	array( 'length' => '3 hours' ),
	$images['meadow'],
	array(
		'course_cat'        => array( 'Design', 'Business' ),
		'course_tag'        => array( 'beginners', 'layout' ),
		'course_track'      => array( 'Website basics' ),
		'course_difficulty' => array( 'Beginner' ),
	)
);
llms_get_post( $course_id )->set_instructors( $llms_instructors );
update_post_meta( $course_id, '_llms_reviews_enabled', 'on' );
update_post_meta( $course_id, '_llms_display_reviews', 'on' );
update_post_meta( $course_id, '_llms_num_reviews', 5 );

// The first section was made by an older version of this script, without a marker.
$llms_first = pbf_find( 'llms-lesson-1', 'lesson' );
if ( $llms_first && ! pbf_find( 'llms-section-1', 'section' ) ) {
	update_post_meta( (int) llms_get_post( $llms_first )->get( 'parent_section' ), '_pbf_test', 'llms-section-1' );
}

$section_1 = pbf_llms_section( 'llms-section-1', $course_id, 'Getting started', 1 );
$section_2 = pbf_llms_section( 'llms-section-2', $course_id, 'Every kind of lesson', 2 );
$section_3 = pbf_llms_section( 'llms-section-3', $course_id, 'A section with a very long title that wraps over several lines in the syllabus', 3 );

$lesson_1 = pbf_llms_lesson( 'llms-lesson-1', array( $course_id, $section_1, 1 ), 'First lesson', $para . $para );
$lesson_2 = pbf_llms_lesson( 'llms-lesson-2', array( $course_id, $section_1, 2 ), 'Second lesson', $para );
$lesson_3 = pbf_llms_lesson( 'llms-lesson-free', array( $course_id, $section_2, 1 ), 'Free lesson (open to everyone)', $para, array( 'free_lesson' => 'yes' ) );
$lesson_4 = pbf_llms_lesson( 'llms-lesson-image', array( $course_id, $section_2, 2 ), 'Lesson with image and excerpt', $para );
$lesson_5 = pbf_llms_lesson( 'llms-lesson-long', array( $course_id, $section_2, 3 ), 'A lesson with a very long title that wraps over several lines in the syllabus and in the lesson navigation', $para );
pbf_llms_lesson(
	'llms-lesson-prerequisite',
	array( $course_id, $section_3, 1 ),
	'Lesson with a prerequisite',
	$para,
	array(
		'has_prerequisite' => 'yes',
		'prerequisite'     => $lesson_5,
	)
);
pbf_llms_lesson(
	'llms-lesson-drip',
	array( $course_id, $section_3, 2 ),
	'Lesson available later',
	$para,
	array(
		'drip_method'    => 'date',
		'date_available' => '01/01/2035',
	)
);

set_post_thumbnail( $lesson_4, $images['lagoon'] );
wp_update_post(
	array(
		'ID'           => $lesson_4,
		'post_excerpt' => 'A lesson excerpt, shown in the syllabus.',
	)
);

if ( ! pbf_find( 'llms-review-1', 'llms_review' ) ) {
	foreach ( array(
		'llms-review-1' => array( 'Clear and short', 'Everything explained in a few steps.', $author_id ),
		'llms-review-2' => array( 'A longer review', $lorem, 1 ),
	) as $key => $llms_review ) {
		pbf_post(
			$key,
			array(
				'post_type'    => 'llms_review',
				'post_parent'  => $course_id,
				'post_title'   => $llms_review[0],
				'post_content' => $llms_review[1],
				'post_author'  => $llms_review[2],
			)
		);
	}
}

/*
 * The quiz (second lesson): every question type LifterLMS has without add-ons, a time limit, unlimited attempts.
 */

$quiz_id = pbf_post(
	'llms-quiz',
	array(
		'post_type'    => 'llms_quiz',
		'post_title'   => 'Test quiz',
		'post_content' => $para,
	)
);
$quiz    = llms_get_post( $quiz_id );
foreach ( array(
	'lesson_id'           => $lesson_2,
	'passing_percent'     => 60,
	'limit_time'          => 'yes',
	'time_limit'          => 30,
	'limit_attempts'      => 'no',
	'show_correct_answer' => 'yes',
) as $prop => $value ) {
	$quiz->set( $prop, $value );
}
llms_get_post( $lesson_2 )->set( 'quiz', $quiz_id );
llms_get_post( $lesson_2 )->set( 'quiz_enabled', 'yes' );

$llms_questions = array(
	array(
		'title'   => 'Which of these is a heading?',
		'type'    => 'choice',
		'choices' => array( array( 'A paragraph', false ), array( 'The big line at the top of the page', true ), array( 'An answer with a long text that wraps over several lines on a phone, to see how the letter beside it lines up', false ) ),
	),
	array(
		'title'          => 'Which of these are colors? (several answers)',
		'type'           => 'choice',
		'multi'          => true,
		'content'        => $lorem,
		'clarifications' => 'Blue and green are colors. This text explains the answer on the results page.',
		'image'          => $images['glacier'],
		'choices'        => array( array( 'Blue', true ), array( 'Green', true ), array( 'Square', false ) ),
	),
	array(
		'title'   => 'Which picture is the darkest?',
		'type'    => 'picture_choice',
		'choices' => array( array( $product_images['ember'], false ), array( $product_images['graphite'], true ), array( $product_images['glacier'], false ) ),
	),
	array(
		'title'   => 'A question can be true or false.',
		'type'    => 'true_false',
		'choices' => array( array( 'True', true ), array( 'False', false ) ),
	),
	array(
		'title'   => 'Only text, nothing to answer',
		'type'    => 'content',
		'content' => $lorem,
		'choices' => array(),
	),
);

if ( ! $quiz->get_questions( 'ids' ) ) {
	foreach ( $llms_questions as $number => $data ) {

		$question_id = $quiz->questions()->create_question(
			array(
				'post_status'   => 'publish',
				'menu_order'    => $number + 1,
				'title'         => $data['title'],
				'question_type' => $data['type'],
			)
		);
		$question    = llms_get_post( $question_id );
		$question->set( 'points', $data['choices'] ? 1 : 0 );
		$question->set( 'multi_choices', empty( $data['multi'] ) ? 'no' : 'yes' );

		if ( ! empty( $data['content'] ) ) {
			$question->set( 'content', $data['content'] );
			$question->set( 'description_enabled', 'yes' );
		}

		if ( ! empty( $data['clarifications'] ) ) {
			$question->set( 'clarifications', $data['clarifications'] );
			$question->set( 'clarifications_enabled', 'yes' );
		}

		if ( ! empty( $data['image'] ) ) {
			$question->set( 'image', array( 'enabled' => 'yes' ) + pbf_llms_picture( $data['image'] ) );
		}

		foreach ( $data['choices'] as $position => $choice ) {
			$question->create_choice(
				array(
					'choice'      => is_int( $choice[0] ) ? pbf_llms_picture( $choice[0] ) : $choice[0],
					'choice_type' => is_int( $choice[0] ) ? 'image' : 'text',
					'correct'     => $choice[1],
					'marker'      => chr( 65 + $position ),
				)
			);
		}

		update_post_meta( $question_id, '_pbf_test', 'llms-question-' . ( $number + 1 ) );
	}
}

/*
 * Memberships: classic layout, block layout (the student has it), and one without image or price.
 */

$membership_id = pbf_llms_product(
	'llms-membership',
	'llms_membership',
	array(
		'post_title'   => 'Test membership',
		'post_content' => $para,
		'post_excerpt' => 'A short membership description, as the catalog shows it.',
	),
	array(
		'restriction_redirect_type' => 'membership',
		'restriction_add_notice'    => 'yes',
		'restriction_notice'        => 'This page is for members only. Join below to see it.',
	),
	$images['dusk'],
	array(
		'membership_cat' => array( 'Plans' ),
		'membership_tag' => array( 'yearly' ),
	)
);
$gold_id       = pbf_llms_product(
	'llms-membership-gold',
	'llms_membership',
	array(
		'post_title'   => 'Gold membership (the student has it)',
		'post_content' => $para . '<!-- wp:llms/instructors /--><!-- wp:llms/pricing-table /-->',
		'post_excerpt' => 'Made with the block layout.',
	),
	array(),
	$images['sand'],
	array( 'membership_cat' => array( 'Plans' ) )
);
update_post_meta( $gold_id, '_llms_blocks_migrated', 'yes' );
pbf_llms_product(
	'llms-membership-no-image',
	'llms_membership',
	array(
		'post_title'   => 'A membership without image or price and with a long title',
		'post_content' => $para,
	)
);

/*
 * Prices: four plans on the test course (one payment, featured sale, monthly with trial, members only).
 */

$plan_single = pbf_llms_plan(
	'llms-plan-single',
	array(
		'product_id' => $course_id,
		'title'      => 'One payment',
		'price'      => 99,
		'content'    => $llms_perks,
		'menu_order' => 1,
	)
);
pbf_llms_plan(
	'llms-plan-sale',
	array(
		'product_id'  => $course_id,
		'title'       => 'Featured and on sale',
		'price'       => 149,
		'on_sale'     => 'yes',
		'sale_price'  => 119,
		'content'     => $llms_perks,
		'visibility'  => 'featured',
		'enroll_text' => 'Get it now',
		'menu_order'  => 2,
	)
);
pbf_llms_plan(
	'llms-plan-monthly',
	array(
		'product_id'        => $course_id,
		'title'             => 'Monthly with trial',
		'price'             => 19,
		'frequency'         => 1,
		'period'            => 'month',
		'length'            => 12,
		'trial_offer'       => 'yes',
		'trial_length'      => 2,
		'trial_period'      => 'week',
		'trial_price'       => 1,
		'access_expiration' => 'limited-period',
		'access_length'     => 1,
		'access_period'     => 'year',
		'content'           => 'Access ends after a year.',
		'menu_order'        => 3,
	)
);
pbf_llms_plan(
	'llms-plan-members',
	array(
		'product_id'                => $course_id,
		'title'                     => 'Members only',
		'price'                     => 49,
		'availability'              => 'members',
		'availability_restrictions' => array( $membership_id ),
		'content'                   => 'For members of the test membership.',
		'menu_order'                => 4,
	)
);
pbf_llms_plan(
	'llms-plan-membership',
	array(
		'product_id' => $membership_id,
		'title'      => 'Yearly',
		'price'      => 199,
		'frequency'  => 1,
		'period'     => 'year',
		'content'    => $llms_perks,
		'menu_order' => 1,
	)
);
pbf_llms_plan(
	'llms-plan-membership-life',
	array(
		'product_id' => $membership_id,
		'title'      => 'Lifetime',
		'price'      => 499,
		'visibility' => 'featured',
		'content'    => $llms_perks,
		'menu_order' => 2,
	)
);
$plan_gold = pbf_llms_plan(
	'llms-plan-gold',
	array(
		'product_id' => $gold_id,
		'title'      => 'Monthly',
		'price'      => 29,
		'frequency'  => 1,
		'period'     => 'month',
	)
);

/*
 * The other courses: the block layout, one per state, and enough for a second catalog page (9 per page).
 */

$blocks_id = pbf_llms_product(
	'llms-course-blocks',
	'course',
	array(
		'post_title'   => 'Course in the block layout',
		'post_content' => $para . $llms_course_blocks,
		'post_excerpt' => $llms_excerpt,
		'menu_order'   => 2,
	),
	array( 'length' => '1 hour' ),
	$images['lagoon'],
	array(
		'course_cat'        => array( 'Design' ),
		'course_difficulty' => array( 'Intermediate' ),
	)
);
llms_get_post( $blocks_id )->set_instructors( $llms_instructors );
update_post_meta( $blocks_id, '_llms_blocks_migrated', 'yes' );

$blocks_section = pbf_llms_section( 'llms-blocks-section', $blocks_id, 'Lessons in the block layout', 1 );
$blocks_lessons = array();
foreach ( array( 1, 2 ) as $number ) {
	$blocks_lessons[ $number ] = pbf_llms_lesson( 'llms-blocks-lesson-' . $number, array( $blocks_id, $blocks_section, $number ), 'Block lesson ' . $number, $para . $llms_lesson_blocks );
	update_post_meta( $blocks_lessons[ $number ], '_llms_blocks_migrated', 'yes' );
}

$llms_states = array(
	'done'         => array( 'Course the student finished', array() ),
	'free'         => array( 'Free course', array() ),
	'full'         => array(
		'Course that is full',
		array(
			'enable_capacity'  => 'yes',
			'capacity'         => 1,
			'capacity_message' => 'Enrollment has closed because the maximum number of allowed students has been reached.',
		),
	),
	'future'       => array(
		'Course that starts later',
		array(
			'time_period'          => 'yes',
			'start_date'           => '01/01/2035',
			'course_opens_message' => 'This course opens on January 1, 2035.',
		),
	),
	'closed'       => array(
		'Course with enrollment closed',
		array(
			'enrollment_period'         => 'yes',
			'enrollment_start_date'     => '01/01/2025',
			'enrollment_end_date'       => '02/01/2025',
			'enrollment_closed_message' => 'Enrollment in this course closed on February 1, 2025.',
		),
	),
	'prerequisite' => array(
		'Course with a prerequisite',
		array(
			'has_prerequisite' => 'yes',
			'prerequisite'     => $course_id,
		),
	),
);

$llms_names   = array_keys( $images );
$llms_order   = 3;
$llms_courses = array();
$done_lessons = array();
foreach ( $llms_states as $key => $state ) {

	$llms_courses[ $key ] = pbf_llms_product(
		'llms-course-' . $key,
		'course',
		array(
			'post_title'   => $state[0],
			'post_content' => $para,
			'post_excerpt' => $llms_excerpt,
			'menu_order'   => $llms_order,
		),
		$state[1],
		$images[ $llms_names[ $llms_order % count( $llms_names ) ] ],
		array( 'course_cat' => array( 'Business' ) )
	);

	$section = pbf_llms_section( 'llms-' . $key . '-section', $llms_courses[ $key ], 'The only section', 1 );
	foreach ( array( 1, 2 ) as $number ) {
		$lesson_id = pbf_llms_lesson( 'llms-' . $key . '-lesson-' . $number, array( $llms_courses[ $key ], $section, $number ), 'Lesson ' . $number, $para );
		if ( 'done' === $key ) {
			$done_lessons[] = $lesson_id;
		}
	}

	pbf_llms_plan(
		'llms-plan-' . $key,
		array(
			'product_id' => $llms_courses[ $key ],
			'title'      => 'free' === $key ? 'Free' : 'One payment',
			'price'      => 'free' === $key ? 0 : 49,
		)
	);

	++$llms_order;
}
pbf_llms_plan(
	'llms-plan-blocks',
	array(
		'product_id' => $blocks_id,
		'title'      => 'One payment',
		'price'      => 59,
		'content'    => $llms_perks,
	)
);

pbf_llms_product(
	'llms-course-empty',
	'course',
	array(
		'post_title'   => 'A course without image, price or lessons and with a very long title that wraps over several lines in the catalog',
		'post_content' => $para,
		'menu_order'   => 9,
	)
);
foreach ( range( 10, 12 ) as $number ) {
	pbf_llms_product(
		'llms-course-sample-' . $number,
		'course',
		array(
			'post_title'   => 'Sample course ' . $number,
			'post_content' => $para,
			'menu_order'   => $number,
		),
		array(),
		$images[ $llms_names[ $number % count( $llms_names ) ] ],
		array( 'course_cat' => array( 'Design' ) )
	);
}

/*
 * Coupon for the checkout.
 */

$coupon = llms_get_post(
	pbf_post(
		'llms-coupon',
		array(
			'post_type'  => 'llms_coupon',
			'post_title' => 'TEST10',
		)
	)
);
$coupon->set( 'coupon_amount', 10 );
$coupon->set( 'discount_type', 'percent' );
$coupon->set( 'plan_type', 'any' );
$coupon->set( 'description', '10% off (test coupon)' );

/*
 * A certificate (block layout) and an achievement, as templates.
 */

$llms_certificate = '<!-- wp:llms/certificate-title --><h1 class="has-text-align-center has-default-font-family">Certificate of Achievement</h1><!-- /wp:llms/certificate-title --><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">Awarded to</p><!-- /wp:paragraph --><!-- wp:heading {"textAlign":"center","level":3} --><h3 class="wp-block-heading has-text-align-center">[llms-user display_name]</h3><!-- /wp:heading --><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">for finishing the course on {earned_date}</p><!-- /wp:paragraph -->';
$certificate_id   = pbf_post(
	'llms-certificate',
	array(
		'post_type'    => 'llms_certificate',
		'post_title'   => 'Test certificate',
		'post_content' => $llms_certificate,
	),
	array( '_llms_certificate_title' => 'Certificate of Achievement' )
);
$achievement_id   = pbf_post(
	'llms-achievement',
	array(
		'post_type'    => 'llms_achievement',
		'post_title'   => 'Test achievement',
		'post_content' => 'Finished a whole course.',
	),
	array( '_llms_achievement_title' => 'Course finished' )
);
set_post_thumbnail( $achievement_id, $product_images['sand'] );

/*
 * What the student did: enrollments, progress, quiz attempts, orders, awards.
 */

foreach ( array( $course_id, $blocks_id, $llms_courses['done'], $gold_id ) as $product_id ) {
	if ( ! $student->is_enrolled( $product_id ) ) {
		$student->enroll( $product_id, 'admin_1' );
	}
}

// Alex Writer takes the one place in the full course.
$llms_author = llms_get_student( $author_id );
if ( ! $llms_author->is_enrolled( $llms_courses['full'] ) ) {
	$llms_author->enroll( $llms_courses['full'], 'admin_1' );
}

// Two quiz attempts: failed (only the first answer right), then passed.
if ( ! $student->quizzes()->get_last_attempt( $quiz_id ) ) {
	foreach ( array( false, true ) as $llms_pass ) {
		$attempt = LLMS_Quiz_Attempt::init( $quiz_id, $lesson_2, $student_id );
		$attempt->start();
		foreach ( $quiz->get_questions() as $number => $question ) {
			$answer = array();
			foreach ( $question->get_choices() as $choice ) {
				if ( (bool) $choice->is_correct() === ( $llms_pass || 0 === $number ) ) {
					$answer[] = $choice->get( 'id' );
					if ( 'yes' !== $question->get( 'multi_choices' ) ) {
						break;
					}
				}
			}
			$attempt->answer_question( $question->get( 'id' ), $answer );
		}
		$attempt->end( ! $llms_pass );
	}
}

// The attempts above took no time: let them show a duration.
$llms_attempts = new LLMS_Query_Quiz_Attempt(
	array(
		'student_id' => $student_id,
		'quiz_id'    => $quiz_id,
	)
);
foreach ( $llms_attempts->get_attempts() as $attempt ) {
	$attempt->set( 'start_date', gmdate( 'Y-m-d H:i:s', strtotime( $attempt->get( 'end_date' ) ) - 754 ) )->save();
}

foreach ( array_merge( array( $lesson_1, $lesson_2, $lesson_3, $blocks_lessons[1] ), $done_lessons ) as $lesson_id ) {
	$student->mark_complete( $lesson_id, 'lesson', 'admin_1' );
}
$student->mark_favorite( $lesson_4, 'lesson' );

$llms_student_orders = $student->get_orders();
if ( empty( $llms_student_orders['count'] ) ) {
	foreach ( array(
		'single'    => $plan_single,
		'recurring' => $plan_gold,
	) as $key => $plan_id ) {
		$llms_plan  = llms_get_post( $plan_id );
		$llms_new   = new LLMS_Order( 'new' );
		$llms_price = $llms_plan->get( 'price' );
		$llms_new->init( $student, $llms_plan, $llms_manual );
		$llms_new->record_transaction(
			array(
				'amount'             => $llms_price,
				'source_description' => 'Test payment',
				'transaction_id'     => 'pbf-test-' . $plan_id,
				'payment_type'       => $key,
			)
		);
		update_post_meta( $llms_new->get( 'id' ), '_pbf_test', 'llms-order-' . $key );
	}
}

foreach ( array(
	'certificate' => $certificate_id,
	'achievement' => $achievement_id,
) as $key => $template_id ) {
	if ( pbf_find( 'llms-my-' . $key, 'llms_my_' . $key ) ) {
		continue;
	}
	$award = call_user_func( array( 'LLMS_Engagement_Handler', 'handle_' . $key ), array( $student_id, $template_id, $llms_courses['done'], null ) );
	if ( is_object( $award ) && ! is_wp_error( $award ) ) {
		update_post_meta( $award->get( 'id' ), '_pbf_test', 'llms-my-' . $key );
	} else {
		pbf_log( 'LifterLMS ' . $key . ': not awarded.' );
	}
}

// The awarded certificate is a copy: keep it like the template, and let visitors see it too.
pbf_post(
	'llms-my-certificate',
	array(
		'post_type'    => 'llms_my_certificate',
		'post_content' => $llms_certificate,
	),
	array( '_llms_allow_sharing' => 'yes' )
);

/*
 * Test pages: the shortcodes, the registration form, and a page for members only.
 */

$llms_shortcodes = array(
	'Courses'               => '[lifterlms_courses posts_per_page="3"]',
	'Memberships'           => '[lifterlms_memberships]',
	'Pricing table'         => '[lifterlms_pricing_table product="' . $course_id . '"]',
	'Access plan button'    => '[lifterlms_access_plan_button id="' . $plan_single . '"]Buy the course[/lifterlms_access_plan_button]',
	'Course information'    => '[lifterlms_course_meta_info course_id="' . $course_id . '"]',
	'Instructors'           => '[lifterlms_course_author course_id="' . $course_id . '" bio="yes"]',
	'Progress and continue' => '[lifterlms_course_continue course_id="' . $course_id . '"]',
	'Continue button'       => '[lifterlms_course_continue_button course_id="' . $course_id . '"]',
	'Course outline'        => '[lifterlms_course_outline course_id="' . $course_id . '" collapse="true" toggles="true"]',
	'Syllabus'              => '[lifterlms_course_syllabus course_id="' . $course_id . '"]',
	'Reviews'               => '[lifterlms_course_reviews course_id="' . $course_id . '"]',
	'My achievements'       => '[lifterlms_my_achievements]',
	'Favorites'             => '[lifterlms_favorites]',
	'Login (visitors only)' => '[lifterlms_login]',
);
$llms_content    = '';
foreach ( $llms_shortcodes as $headline => $shortcode ) {
	$llms_content .= '<!-- wp:heading --><h2 class="wp-block-heading">' . $headline . '</h2><!-- /wp:heading --><!-- wp:shortcode -->' . $shortcode . '<!-- /wp:shortcode -->';
}

foreach ( array(
	'llms-page-shortcodes' => array( 'LifterLMS shortcodes', 'lifterlms-shortcodes', $llms_content ),
	'llms-page-register'   => array( 'LifterLMS registration', 'lifterlms-registration', '<!-- wp:shortcode -->[lifterlms_registration]<!-- /wp:shortcode -->' ),
	'llms-page-members'    => array( 'Members only (Test membership)', 'lifterlms-members-only', $para ),
) as $key => $llms_page ) {
	$llms_page_id = pbf_post(
		$key,
		array(
			'post_type'    => 'page',
			'post_title'   => $llms_page[0],
			'post_name'    => $llms_page[1],
			'post_parent'  => $parent_page,
			'post_content' => $llms_page[2],
		)
	);
	if ( 'llms-page-members' === $key ) {
		update_post_meta( $llms_page_id, '_llms_is_restricted', 'yes' );
		update_post_meta( $llms_page_id, '_llms_restricted_levels', array( $membership_id ) );
	}
}

remove_filter( 'pre_wp_mail', '__return_false' );

pbf_log( 'LifterLMS: 12 courses, 3 memberships, quiz, prices, coupon TEST10, and Sam Student (#' . $student_id . ') with progress, orders, certificate and achievement.' );
