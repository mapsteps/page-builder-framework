<?php
/**
 * Test site: builds the test content on pbfredo.local (dev only, never shipped).
 *
 * Run from the site root (app/public), PHP command in README.md. Safe to run again: everything it makes is marked
 * (post meta / term meta _pbf_test, user meta) and updated in place; nothing else is touched, no setting is saved.
 *
 * @package Page Builder Framework
 */

// phpcs:disable WordPress.WP.GlobalVariablesOverride.Prohibited, WordPress.PHP.DevelopmentFunctions -- CLI script.
// phpcs:disable WordPress.WP.AlternativeFunctions.rand_seeding_mt_srand, WordPress.WP.AlternativeFunctions.rand_mt_rand -- Seeded on purpose: the same images every run.

if ( 'cli' !== PHP_SAPI ) {
	die( "Can't access directly" );
}

require getcwd() . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/nav-menu.php';

wp_set_current_user( 1 );

/**
 * Print a line.
 *
 * @param string $text The text.
 */
function pbf_log( $text ) {
	echo $text . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Find a marked post.
 *
 * @param string $key  The marker.
 * @param string $type The post type.
 *
 * @return int The post ID or 0.
 */
function pbf_find( $key, $type = 'any' ) {

	$found = get_posts(
		array(
			'post_type'      => $type,
			'post_status'    => 'any',
			'meta_key'       => '_pbf_test', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	return $found ? (int) $found[0] : 0;

}

/**
 * Create or update a marked post.
 *
 * @param string $key  The marker.
 * @param array  $post Post fields.
 * @param array  $meta Post meta.
 *
 * @return int The post ID.
 */
function pbf_post( $key, $post, $meta = array() ) {

	$post = wp_parse_args(
		$post,
		array(
			'post_type'   => 'post',
			'post_status' => 'publish',
		)
	);

	$id = pbf_find( $key, $post['post_type'] );

	if ( $id ) {
		$post['ID'] = $id;
		wp_update_post( wp_slash( $post ) );
	} else {
		$id = wp_insert_post( wp_slash( $post ) );
	}

	update_post_meta( $id, '_pbf_test', $key );

	foreach ( $meta as $meta_key => $value ) {
		update_post_meta( $id, $meta_key, $value );
	}

	return $id;

}

/**
 * Create or find a term.
 *
 * @param string $name     The name.
 * @param string $taxonomy The taxonomy.
 * @param array  $args     Term args.
 *
 * @return int The term ID.
 */
function pbf_term( $name, $taxonomy, $args = array() ) {

	$slug = isset( $args['slug'] ) ? $args['slug'] : sanitize_title( $name );
	$term = get_term_by( 'slug', $slug, $taxonomy );

	if ( $term ) {
		wp_update_term( $term->term_id, $taxonomy, $args );
		return (int) $term->term_id;
	}

	$term = wp_insert_term( $name, $taxonomy, $args );

	return (int) $term['term_id'];

}

/*
 * 1. Images: drawn here (no downloads), soft gradients with a few shapes and a label.
 */

/**
 * Draw an image and add it to the media library (once).
 *
 * @param string $key    The marker.
 * @param string $title  The label and title.
 * @param int    $width  Width.
 * @param int    $height Height.
 * @param array  $colors Two RGB colors for the gradient.
 *
 * @return int The attachment ID.
 */
function pbf_image( $key, $title, $width, $height, $colors ) {

	$id = pbf_find( $key, 'attachment' );

	if ( $id ) {
		return $id;
	}

	$image = imagecreatetruecolor( $width, $height );

	// Diagonal gradient.
	for ( $y = 0; $y < $height; $y++ ) {
		$t   = $y / $height;
		$col = imagecolorallocate(
			$image,
			(int) ( $colors[0][0] + ( $colors[1][0] - $colors[0][0] ) * $t ),
			(int) ( $colors[0][1] + ( $colors[1][1] - $colors[0][1] ) * $t ),
			(int) ( $colors[0][2] + ( $colors[1][2] - $colors[0][2] ) * $t )
		);
		imageline( $image, 0, $y, $width, $y, $col );
	}

	// A few soft circles.
	imagealphablending( $image, true );
	mt_srand( crc32( $key ) );
	for ( $i = 0; $i < 6; $i++ ) {
		$size = mt_rand( (int) ( $height * .2 ), (int) ( $height * .7 ) );
		$fill = imagecolorallocatealpha( $image, 255, 255, 255, mt_rand( 105, 120 ) );
		imagefilledellipse( $image, mt_rand( 0, $width ), mt_rand( 0, $height ), $size, $size, $fill );
	}

	// Label.
	$font = 'C:/Windows/Fonts/segoeuib.ttf';
	if ( file_exists( $font ) ) {
		$white = imagecolorallocatealpha( $image, 255, 255, 255, 20 );
		$size  = (int) ( min( $width, $height ) / 14 );
		$box   = imagettfbbox( $size, 0, $font, $title );
		imagettftext( $image, $size, 0, (int) ( ( $width - ( $box[2] - $box[0] ) ) / 2 ), (int) ( $height / 2 + $size / 2 ), $white, $font, $title );
		$small = imagecolorallocatealpha( $image, 255, 255, 255, 60 );
		imagettftext( $image, (int) ( $size / 3 ), 0, 24, $height - 24, $small, $font, $width . ' × ' . $height );
	}

	$upload = wp_upload_dir();
	$file   = $upload['path'] . '/pbf-test-' . $key . '.jpg';
	imagejpeg( $image, $file, 86 );
	imagedestroy( $image );

	$id = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_mime_type' => 'image/jpeg',
			'post_status'    => 'inherit',
			'post_excerpt'   => 'Test image: ' . $title,
		),
		$file
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	update_post_meta( $id, '_pbf_test', $key );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );

	return $id;

}

$palettes = array(
	'lagoon'   => array( array( 14, 116, 144 ), array( 30, 58, 138 ) ),
	'meadow'   => array( array( 22, 163, 74 ), array( 21, 94, 117 ) ),
	'ember'    => array( array( 234, 88, 12 ), array( 159, 18, 57 ) ),
	'dusk'     => array( array( 124, 58, 237 ), array( 30, 27, 75 ) ),
	'sand'     => array( array( 217, 119, 6 ), array( 120, 53, 15 ) ),
	'glacier'  => array( array( 56, 189, 248 ), array( 30, 64, 175 ) ),
	'orchid'   => array( array( 219, 39, 119 ), array( 88, 28, 135 ) ),
	'graphite' => array( array( 71, 85, 105 ), array( 15, 23, 42 ) ),
);

$images = array();
foreach ( $palettes as $name => $colors ) {
	$images[ $name ] = pbf_image( 'image-' . $name, ucfirst( $name ), 1600, 1000, $colors );
}

$product_images = array();
foreach ( $palettes as $name => $colors ) {
	$product_images[ $name ] = pbf_image( 'product-' . $name, ucfirst( $name ), 1000, 1000, array_reverse( $colors ) );
}

pbf_log( 'Images: ' . count( $images ) . ' wide, ' . count( $product_images ) . ' square.' );

/*
 * 2. A second author with a bio and avatar (no login: random password, never used).
 */

$author = get_user_by( 'login', 'pbf-test-author' );
if ( ! $author ) {
	$author_id = wp_insert_user(
		array(
			'user_login'   => 'pbf-test-author',
			'user_pass'    => wp_generate_password( 32 ),
			'user_email'   => 'pbf-test-author@example.com',
			'display_name' => 'Alex Writer',
			'first_name'   => 'Alex',
			'last_name'    => 'Writer',
			'role'         => 'author',
		)
	);
} else {
	$author_id = $author->ID;
}
wp_update_user(
	array(
		'ID'          => $author_id,
		'description' => 'Alex writes the test posts that need a second author: the author archive, the author box with bio and avatar, and posts by someone other than the site owner.',
	)
);
update_user_meta( $author_id, '_pbf_test', 'author' );
pbf_log( 'Author: Alex Writer (#' . $author_id . ').' );

/*
 * 3. Blog: categories, tags, special posts, featured images on most sample posts.
 */

$cat_sample = pbf_term( 'Sample Posts', 'category', array( 'description' => 'The sample posts for pagination and the blog layouts. This text is the category description, shown under the archive title.' ) );
$cat_parent = pbf_term( 'Guides', 'category', array( 'description' => 'A parent category (for nested categories and breadcrumbs).' ) );
$cat_child  = pbf_term( 'Advanced guides', 'category', array( 'parent' => $cat_parent ) );
$tags       = array( 'design', 'layout', 'performance', 'accessibility', 'typography' );

$lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante venenatis dapibus posuere velit aliquet. Donec ullamcorper nulla non metus auctor fringilla. Maecenas sed diam eget risus varius blandit sit amet non magna.';
$para  = '<!-- wp:paragraph --><p>' . $lorem . '</p><!-- /wp:paragraph -->';

// Featured images on the sample posts: every third one stays without, for the "no image" case.
$sample_posts = get_posts(
	array(
		'category'       => $cat_sample,
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'ASC',
	)
);
$names        = array_keys( $images );
foreach ( $sample_posts as $i => $sample ) {
	if ( 2 === $i % 3 ) {
		delete_post_thumbnail( $sample->ID );
	} else {
		set_post_thumbnail( $sample->ID, $images[ $names[ $i % count( $names ) ] ] );
	}
	wp_set_post_tags( $sample->ID, array( $tags[ $i % count( $tags ) ], $tags[ ( $i + 2 ) % count( $tags ) ] ) );
}
pbf_log( 'Sample posts: featured images and tags on ' . count( $sample_posts ) . ' posts.' );

$blog = array(
	'post-sticky' => array(
		'post_title'    => 'A sticky post (pinned to the top of the blog)',
		'post_content'  => $para . $para,
		'post_category' => array( $cat_sample ),
		'image'         => 'ember',
		'sticky'        => true,
	),
	'post-password' => array(
		'post_title'    => 'A password-protected post',
		'post_content'  => $para,
		'post_password' => 'test',
		'post_category' => array( $cat_sample ),
	),
	'post-paged' => array(
		'post_title'    => 'A post split into pages',
		'post_content'  => '<!-- wp:paragraph --><p>Page one. ' . $lorem . '</p><!-- /wp:paragraph --><!-- wp:nextpage --><!--nextpage--><!-- /wp:nextpage --><!-- wp:paragraph --><p>Page two. ' . $lorem . '</p><!-- /wp:paragraph --><!-- wp:nextpage --><!--nextpage--><!-- /wp:nextpage --><!-- wp:paragraph --><p>Page three. ' . $lorem . '</p><!-- /wp:paragraph -->',
		'post_category' => array( $cat_parent ),
		'image'         => 'glacier',
	),
	'post-long' => array(
		'post_title'    => 'A very long post title that wraps over several lines to show how headings, archive titles, breadcrumbs and the previous and next links handle it',
		'post_content'  => $para,
		'post_category' => array( $cat_child ),
		'image'         => 'dusk',
	),
	'post-author' => array(
		'post_title'    => 'A post by the second author',
		'post_content'  => $para . $para,
		'post_category' => array( $cat_child ),
		'post_author'   => $author_id,
		'image'         => 'meadow',
		'tags'          => array( 'design', 'accessibility' ),
	),
	'post-closed' => array(
		'post_title'     => 'A post with comments closed',
		'post_content'   => $para,
		'post_category'  => array( $cat_parent ),
		'comment_status' => 'closed',
		'comments'       => 2,
	),
	'post-no-image' => array(
		'post_title'    => 'A post without featured image or excerpt, only text',
		'post_content'  => $para . $para . $para,
		'post_category' => array( $cat_parent ),
	),
	'post-excerpt' => array(
		'post_title'    => 'A post with a hand-written excerpt',
		'post_excerpt'  => 'This is the hand-written excerpt. Archives show it instead of the start of the post.',
		'post_content'  => $para . $para,
		'post_category' => array( $cat_parent ),
		'image'         => 'sand',
	),
	'post-comments' => array(
		'post_title'    => 'A post with a long discussion',
		'post_content'  => $para,
		'post_category' => array( $cat_parent ),
		'image'         => 'orchid',
		'comments'      => 8,
	),
);

$blog_ids = array();
foreach ( $blog as $key => $data ) {

	$extra = array_intersect_key( $data, array_flip( array( 'image', 'sticky', 'tags', 'comments' ) ) );
	$post  = array_diff_key( $data, $extra );

	$id               = pbf_post( $key, $post );
	$blog_ids[ $key ] = $id;

	if ( ! empty( $extra['image'] ) ) {
		set_post_thumbnail( $id, $images[ $extra['image'] ] );
	}

	if ( ! empty( $extra['sticky'] ) ) {
		stick_post( $id );
	}

	if ( ! empty( $extra['tags'] ) ) {
		wp_set_post_tags( $id, $extra['tags'] );
	}

	if ( ! empty( $extra['comments'] ) && ! get_comments(
		array(
			'post_id' => $id,
			'count'   => true,
		)
	) ) {
		$parent = 0;
		for ( $c = 1; $c <= $extra['comments']; $c++ ) {
			$by_author  = 0 === $c % 4;
			$comment_id = wp_insert_comment(
				array(
					'comment_post_ID'      => $id,
					'comment_author'       => $by_author ? 'davidv' : 'Visitor ' . $c,
					'comment_author_email' => $by_author ? get_userdata( 1 )->user_email : 'visitor' . $c . '@example.com',
					'user_id'              => $by_author ? 1 : 0,
					'comment_content'      => 'Comment ' . $c . '. ' . substr( $lorem, 0, 40 + $c * 12 ),
					'comment_parent'       => ( 0 === $c % 3 ) ? $parent : 0,
					'comment_approved'     => 1,
					'comment_date'         => gmdate( 'Y-m-d H:i:s', time() - ( 20 - $c ) * HOUR_IN_SECONDS ),
				)
			);
			$parent     = $comment_id;
		}
		wp_insert_comment(
			array(
				'comment_post_ID'  => $id,
				'comment_author'   => 'Another blog',
				'comment_type'     => 'pingback',
				'comment_content'  => 'A pingback from another blog.',
				'comment_approved' => 1,
			)
		);
	}
}
pbf_log( 'Blog: ' . count( $blog_ids ) . ' special posts.' );

/*
 * 4. Pages: one parent "Test pages" with a page per option (also shows nested breadcrumbs).
 */

$parent_page = pbf_post(
	'page-parent',
	array(
		'post_type'    => 'page',
		'post_title'   => 'Test pages',
		'post_name'    => 'test-pages',
		'post_content' => '<!-- wp:paragraph --><p>Every page option of the theme and Premium on its own page. The full list with links is on the Test Index.</p><!-- /wp:paragraph --><!-- wp:page-list {"parentPageID":0} /-->',
	)
);

$page_text = $para . '<!-- wp:paragraph --><p>' . $lorem . ' ' . $lorem . '</p><!-- /wp:paragraph -->';

$pages = array(
	'page-full-width'    => array( 'Full width', array( 'wpbf_options' => array( 'full-width' ) ), 'No content container: the content touches the window edges.' ),
	'page-contained'     => array( 'Contained', array( 'wpbf_options' => array( 'contained' ) ), 'The content in the page container.' ),
	'page-custom-width'  => array(
		'Custom width (800px)',
		array(
			'wpbf_options' => array(
				'custom-width',
				'custom_width_value' => '800px',
			),
		),
		'The content container at 800px.',
	),
	'page-no-title'      => array( 'Without title', array( 'wpbf_options' => array( 'remove-title' ) ), 'The page title is removed.' ),
	'page-no-header'     => array( 'Without header and footer', array( 'wpbf_options' => array( 'remove-header', 'remove-footer' ) ), 'Header and footer are removed on this page.' ),
	'page-sidebar-left'  => array( 'With sidebar on the left', array( 'wpbf_sidebar_position' => 'left' ), 'Pages have no sidebar by default; this one has it on the left.' ),
	'page-sidebar-right' => array( 'With sidebar on the right', array( 'wpbf_sidebar_position' => 'right' ), 'This page has the sidebar on the right.' ),
	'page-transparent'   => array(
		'Transparent header (Premium)',
		array(
			'wpbf_premium_options' => array( 'transparent-header' ),
			'wpbf_options'         => array( 'full-width', 'remove-title' ),
		),
		'The header lies over the content. The cover below starts at the very top.',
	),
	'page-comments'      => array( 'With comments', array(), 'Pages can have comments too.' ),
	'page-paged'         => array( 'Split into pages', array(), '' ),
);

$page_ids = array();
foreach ( $pages as $key => $data ) {

	$content = '<!-- wp:paragraph --><p><strong>' . $data[2] . '</strong></p><!-- /wp:paragraph -->' . $page_text;

	if ( 'page-transparent' === $key ) {
		$content = '<!-- wp:cover {"url":"' . wp_get_attachment_url( $images['lagoon'] ) . '","id":' . $images['lagoon'] . ',"dimRatio":30,"minHeight":520,"align":"full"} --><div class="wp-block-cover alignfull" style="min-height:520px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background wp-image-' . $images['lagoon'] . '" alt="" src="' . wp_get_attachment_url( $images['lagoon'] ) . '" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1} --><h1 class="wp-block-heading has-text-align-center">Transparent header</h1><!-- /wp:heading --></div></div><!-- /wp:cover -->' . $content;
	}

	if ( 'page-paged' === $key ) {
		$content = '<!-- wp:paragraph --><p>Page one of three.</p><!-- /wp:paragraph -->' . $para . '<!-- wp:nextpage --><!--nextpage--><!-- /wp:nextpage --><!-- wp:paragraph --><p>Page two of three.</p><!-- /wp:paragraph -->' . $para . '<!-- wp:nextpage --><!--nextpage--><!-- /wp:nextpage --><!-- wp:paragraph --><p>Page three of three.</p><!-- /wp:paragraph -->';
	}

	$id = pbf_post(
		$key,
		array(
			'post_type'      => 'page',
			'post_parent'    => $parent_page,
			'post_title'     => $data[0],
			'post_content'   => $content,
			'comment_status' => 'page-comments' === $key ? 'open' : 'closed',
			'menu_order'     => count( $page_ids ),
		),
		$data[1]
	);

	set_post_thumbnail( $id, $images[ $names[ count( $page_ids ) % count( $names ) ] ] );

	$page_ids[ $key ] = $id;
}

// A third level, for deep breadcrumbs.
pbf_post(
	'page-grandchild',
	array(
		'post_type'    => 'page',
		'post_parent'  => $page_ids['page-contained'],
		'post_title'   => 'A page three levels deep',
		'post_content' => $para,
	)
);

if ( ! get_comments(
	array(
		'post_id' => $page_ids['page-comments'],
		'count'   => true,
	)
) ) {
	wp_insert_comment(
		array(
			'comment_post_ID'      => $page_ids['page-comments'],
			'comment_author'       => 'Visitor',
			'comment_author_email' => 'visitor@example.com',
			'comment_content'      => 'A comment on a page.',
			'comment_approved'     => 1,
		)
	);
}

pbf_log( 'Pages: ' . count( $page_ids ) . ' under "Test pages".' );

/*
 * 5. Premium: shortcodes page and Custom Sections.
 */

$shortcodes_page = pbf_post(
	'page-shortcodes',
	array(
		'post_type'    => 'page',
		'post_parent'  => $parent_page,
		'post_title'   => 'Premium shortcodes',
		'menu_order'   => 20,
		'post_content' => implode(
			'',
			array(
				'<!-- wp:paragraph --><p>Every shortcode of the Premium Add-On. The social icons need a social switch (they show what is set in the Customizer; nothing is set on this site).</p><!-- /wp:paragraph -->',
				'<!-- wp:heading --><h2 class="wp-block-heading">&#91;social&#93;</h2><!-- /wp:heading --><!-- wp:shortcode -->[social]<!-- /wp:shortcode -->',
				'<!-- wp:heading --><h2 class="wp-block-heading">&#91;wpbf_year&#93;</h2><!-- /wp:heading --><!-- wp:paragraph --><p>© [wpbf_year]</p><!-- /wp:paragraph -->',
				'<!-- wp:heading --><h2 class="wp-block-heading">&#91;wpbf-breadcrumbs&#93;</h2><!-- /wp:heading --><!-- wp:shortcode -->[wpbf-breadcrumbs]<!-- /wp:shortcode -->',
				'<!-- wp:heading --><h2 class="wp-block-heading">&#91;wpbf-responsive-video&#93; with opt-in</h2><!-- /wp:heading --><!-- wp:shortcode -->[wpbf-responsive-video src="https://www.youtube.com/embed/ScMzIvxBSi4" opt_in="1"]<!-- /wp:shortcode -->',
				'<!-- wp:heading --><h2 class="wp-block-heading">&#91;wpbf-responsive-video&#93; without opt-in</h2><!-- /wp:heading --><!-- wp:shortcode -->[wpbf-responsive-video src="https://www.youtube.com/embed/aqz-KE-bpKQ"]<!-- /wp:shortcode -->',
				'<!-- wp:heading --><h2 class="wp-block-heading">&#91;wpbf-woo-menu-item&#93; and &#91;wpbf-edd-menu-item&#93;</h2><!-- /wp:heading --><!-- wp:shortcode -->[wpbf-woo-menu-item]<!-- /wp:shortcode --><!-- wp:shortcode -->[wpbf-edd-menu-item]<!-- /wp:shortcode -->',
			)
		),
	)
);

$sections_page = pbf_post(
	'page-sections',
	array(
		'post_type'    => 'page',
		'post_parent'  => $parent_page,
		'post_title'   => 'Premium Custom Sections',
		'menu_order'   => 21,
		'post_content' => '<!-- wp:paragraph --><p>Custom Sections placed into theme hooks show on this page only: one before the content, one after the header, one in the sidebar, one hidden on phones, one for logged-out visitors only. "Display Theme Hooks" in the admin bar marks every hook. The header and footer replacements have their own pages.</p><!-- /wp:paragraph -->' . $para,
	),
	array( 'wpbf_sidebar_position' => 'right' )
);

$section_header_page = pbf_post(
	'page-section-header',
	array(
		'post_type'    => 'page',
		'post_parent'  => $sections_page,
		'post_title'   => 'Custom header and footer',
		'post_content' => '<!-- wp:paragraph --><p>On this page a Custom Section replaces the theme header, another one the footer.</p><!-- /wp:paragraph -->' . $para,
	)
);

$box = function ( $text, $color ) {
	return '<!-- wp:group {"style":{"spacing":{"padding":{"top":"16px","bottom":"16px","left":"20px","right":"20px"}},"color":{"background":"' . $color . '","text":"#ffffff"}},"layout":{"type":"constrained"}} --><div class="wp-block-group has-text-color has-background" style="color:#ffffff;background-color:' . $color . ';padding-top:16px;padding-right:20px;padding-bottom:16px;padding-left:20px"><!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->';
};

$only_on = function ( $page_id ) {
	return array(
		'_wpbf_display_rule_parent' => array( 1 => 'pages' ),
		'_wpbf_display_rule_child'  => array( 1 => (string) $page_id ),
	);
};

$sections = array(
	'section-after-header' => array( 'Section after the header', 'hooks', 'wpbf_after_header', $box( 'Custom Section in the hook "wpbf_after_header".', '#2563eb' ), $only_on( $sections_page ) ),
	'section-content'      => array( 'Section before the content', 'hooks', 'wpbf_content_open', $box( 'Custom Section in the hook "wpbf_content_open".', '#15803d' ), $only_on( $sections_page ) ),
	'section-sidebar'      => array( 'Section in the sidebar', 'hooks', 'wpbf_sidebar_open', $box( 'Custom Section at the top of the sidebar.', '#7c3aed' ), $only_on( $sections_page ) ),
	'section-not-phone'    => array( 'Section hidden on phones', 'hooks', 'wpbf_content_close', $box( 'Hidden on phones (resize the window).', '#b45309' ), $only_on( $sections_page ) + array( '_wpbf_hide_on_mobile' => '1' ) ),
	'section-visitors'     => array( 'Section for logged-out visitors', 'hooks', 'wpbf_content_close', $box( 'Only logged-out visitors see this.', '#be123c' ), $only_on( $sections_page ) + array( '_wpbf_restrict_access' => 'logged-out' ) ),
	'section-header'       => array( 'Custom header', 'header', '', $box( '<strong>Custom header</strong>: a Custom Section replaces the theme header on this page.', '#0f172a' ), $only_on( $section_header_page ) ),
	'section-footer'       => array( 'Custom footer', 'footer', '', $box( '<strong>Custom footer</strong>: a Custom Section replaces the theme footer on this page.', '#0f172a' ), $only_on( $section_header_page ) ),
);

foreach ( $sections as $key => $data ) {
	pbf_post(
		$key,
		array(
			'post_type'    => 'wpbf_hooks',
			'post_title'   => $data[0],
			'post_content' => $data[3],
		),
		array_merge(
			array(
				'_wpbf_hook_location' => $data[1],
				'_wpbf_hook_action'   => $data[2],
				'_wpbf_hook_priority' => '10',
			),
			$data[4]
		)
	);
}
pbf_log( 'Premium: shortcodes page and ' . count( $sections ) . ' Custom Sections.' );

/*
 * 6. Menus: the full test menu (4 levels, descriptions, mega menu) and a small menu (pre-header, footer).
 */

/**
 * Create or reset a menu.
 *
 * @param string $slug The menu slug.
 * @param string $name The menu name.
 *
 * @return int The menu ID.
 */
function pbf_menu( $slug, $name ) {

	$menu = wp_get_nav_menu_object( $slug );

	if ( $menu ) {
		foreach ( wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) ) as $item ) {
			wp_delete_post( $item->ID, true );
		}
		return (int) $menu->term_id;
	}

	$id = wp_create_nav_menu( $name );
	wp_update_term( $id, 'nav_menu', array( 'slug' => $slug ) );

	return (int) $id;

}

/**
 * Add a menu item.
 *
 * @param int    $menu   The menu.
 * @param string $title  The title.
 * @param string $url    The URL.
 * @param int    $parent_id The parent item.
 * @param string $desc   The description.
 * @param string $classes CSS classes (the mega menu is set with classes).
 *
 * @return int The item ID.
 */
function pbf_menu_item( $menu, $title, $url, $parent_id = 0, $desc = '', $classes = '' ) {

	return wp_update_nav_menu_item(
		$menu,
		0,
		array(
			'menu-item-title'       => $title,
			'menu-item-url'         => $url,
			'menu-item-parent-id'   => $parent_id,
			'menu-item-description' => $desc,
			'menu-item-status'      => 'publish',
			'menu-item-type'        => 'custom',
			'menu-item-classes'     => $classes,
		)
	);

}

$home = home_url( '/' );
$menu = pbf_menu( 'test-menu', 'Test menu (all features)' );

pbf_menu_item( $menu, 'Home', $home, 0, 'Menu item description' );

$blog_item = pbf_menu_item( $menu, 'Blog', get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : $home . 'blog/' );
$level_2   = pbf_menu_item( $menu, 'Categories', get_category_link( $cat_parent ), $blog_item );
$level_3   = pbf_menu_item( $menu, 'Guides', get_category_link( $cat_parent ), $level_2 );
pbf_menu_item( $menu, 'Advanced guides (level 4)', get_category_link( $cat_child ), $level_3 );
pbf_menu_item( $menu, 'Sample Posts', get_category_link( $cat_sample ), $level_2 );
pbf_menu_item( $menu, 'Author archive', get_author_posts_url( $author_id ), $blog_item );
pbf_menu_item( $menu, 'A long menu item label that wraps', get_permalink( $blog_ids['post-long'] ), $blog_item );

$mega    = pbf_menu_item( $menu, 'Mega menu', '#', 0, '', 'wpbf-mega-menu wpbf-mega-menu-container-width wpbf-mega-menu-4' );
$columns = array(
	'Pages'    => array(
		'Full width'    => 'page-full-width',
		'Without title' => 'page-no-title',
		'With sidebar'  => 'page-sidebar-left',
	),
	'Premium'  => array(
		'Shortcodes'         => $shortcodes_page,
		'Custom Sections'    => $sections_page,
		'Transparent header' => 'page-transparent',
	),
	'Shop'     => array(
		'Shop'     => 'shop',
		'Cart'     => 'cart',
		'Checkout' => 'checkout',
	),
	'Featured' => array(),
);
foreach ( $columns as $headline => $links ) {
	$column = pbf_menu_item( $menu, $headline, '#', $mega, 'Featured' === $headline ? '<img src="' . wp_get_attachment_image_url( $images['dusk'], 'medium' ) . '" alt=""><br>A column with an image in its description.' : '' );
	foreach ( $links as $title => $target ) {
		if ( is_int( $target ) ) {
			$url = get_permalink( $target );
		} elseif ( isset( $page_ids[ $target ] ) ) {
			$url = get_permalink( $page_ids[ $target ] );
		} else {
			$url = $home . $target . '/';
		}
		pbf_menu_item( $menu, $title, $url, $column );
	}
}

$pages_item = pbf_menu_item( $menu, 'Test pages', get_permalink( $parent_page ) );
foreach ( $page_ids as $key => $id ) {
	pbf_menu_item( $menu, get_the_title( $id ), get_permalink( $id ), $pages_item );
}

$small = pbf_menu( 'test-small-menu', 'Test small menu (pre-header, footer)' );
pbf_menu_item( $small, 'Imprint', '#' );
pbf_menu_item( $small, 'Privacy', '#' );
pbf_menu_item( $small, 'Contact', '#' );

pbf_log( 'Menus: "Test menu (all features)" and "Test small menu".' );

/*
 * 7. Widgets: block widgets in every empty widget area (shop, product, EDD, Filter sidebar, footer columns).
 */

$sidebars = get_option( 'sidebars_widgets', array() );
$blocks   = get_option( 'widget_block', array() );
$widgets  = array(
	'wpbf-woocommerce-sidebar'            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Shop sidebar</h4><!-- /wp:heading --><!-- wp:woocommerce/product-categories /-->', '<!-- wp:search {"label":"Search products","buttonText":"Search","query":{"post_type":"product"}} /-->' ),
	'wpbf-woocommerce-product-sidebar'    => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Product sidebar</h4><!-- /wp:heading --><!-- wp:paragraph --><p>Free shipping from $50.</p><!-- /wp:paragraph -->' ),
	'wpbf-woocommerce-off-canvas-sidebar' => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Filter</h4><!-- /wp:heading --><!-- wp:woocommerce/product-categories /-->', '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Price</h4><!-- /wp:heading --><!-- wp:paragraph --><p>A widget in the off-canvas Filter sidebar.</p><!-- /wp:paragraph -->' ),
	'wpbf-edd-sidebar'                    => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Downloads sidebar</h4><!-- /wp:heading --><!-- wp:categories /-->' ),
	'wpbf-edd-product-sidebar'            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Download sidebar</h4><!-- /wp:heading --><!-- wp:paragraph --><p>Instant download after purchase.</p><!-- /wp:paragraph -->' ),
	'llms_course_widgets_side'            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Course sidebar</h4><!-- /wp:heading --><!-- wp:paragraph --><p>LifterLMS shows this widget area on courses.</p><!-- /wp:paragraph -->' ),
	'llms_lesson_widgets_side'            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Lesson sidebar</h4><!-- /wp:heading --><!-- wp:paragraph --><p>LifterLMS shows this widget area on lessons and quizzes.</p><!-- /wp:paragraph -->' ),
	'footer-2'                            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Recent posts</h4><!-- /wp:heading --><!-- wp:latest-posts {"postsToShow":3} /-->' ),
	'footer-3'                            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Categories</h4><!-- /wp:heading --><!-- wp:categories /-->' ),
	'footer-4'                            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Follow</h4><!-- /wp:heading --><!-- wp:paragraph --><p>A footer widget with a <a href="#">link</a>.</p><!-- /wp:paragraph -->' ),
	'footer-5'                            => array( '<!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Fifth column</h4><!-- /wp:heading --><!-- wp:paragraph --><p>Only with five footer columns.</p><!-- /wp:paragraph -->' ),
);

$next = $blocks ? max( array_filter( array_keys( $blocks ), 'is_int' ) + array( 0 ) ) + 1 : 1;
foreach ( $widgets as $area => $contents ) {
	if ( ! empty( $sidebars[ $area ] ) ) {
		continue; // Never replace widgets someone placed.
	}
	$sidebars[ $area ] = array();
	foreach ( $contents as $content ) {
		$blocks[ $next ]     = array( 'content' => $content );
		$sidebars[ $area ][] = 'block-' . $next;
		++$next;
	}
}
update_option( 'widget_block', $blocks );
update_option( 'sidebars_widgets', $sidebars );
pbf_log( 'Widgets: every empty widget area filled.' );

/*
 * 8. WooCommerce: product images and galleries (for Premium's image flip), upsells and cross-sells.
 */

if ( function_exists( 'wc_get_products' ) ) {
	$products = wc_get_products(
		array(
			'limit'   => -1,
			'orderby' => 'ID',
			'order'   => 'ASC',
		)
	);
	$pnames   = array_keys( $product_images );
	foreach ( $products as $i => $product ) {
		// Every fourth product keeps the placeholder, for the "no image" case.
		if ( 3 === $i % 4 ) {
			continue;
		}
		$product->set_image_id( $product_images[ $pnames[ $i % count( $pnames ) ] ] );
		if ( 0 === $i % 2 ) {
			$product->set_gallery_image_ids( array( $product_images[ $pnames[ ( $i + 3 ) % count( $pnames ) ] ], $product_images[ $pnames[ ( $i + 5 ) % count( $pnames ) ] ] ) );
		}
		$product->save();
	}
	$hoodie = wc_get_product( wc_get_product_id_by_sku( 'woo-hoodie' ) );
	if ( $hoodie ) {
		$ids = wp_list_pluck( array_slice( $products, 0, 4 ), 'id' );
		$hoodie->set_upsell_ids( array_diff( $ids, array( $hoodie->get_id() ) ) );
		$hoodie->set_cross_sell_ids( array_diff( $ids, array( $hoodie->get_id() ) ) );
		$hoodie->save();
	}
	pbf_log( 'WooCommerce: images on ' . count( $products ) . ' products (every fourth stays without), upsells on the Hoodie.' );
}

/*
 * 9. EDD: images on the downloads.
 */

$downloads = get_posts(
	array(
		'post_type'      => 'download',
		'posts_per_page' => -1,
	)
);
foreach ( $downloads as $i => $download ) {
	if ( 3 !== $i ) {
		set_post_thumbnail( $download->ID, $product_images[ array_keys( $product_images )[ ( $i + 2 ) % count( $product_images ) ] ] );
	}
}
pbf_log( 'EDD: images on ' . count( $downloads ) . ' downloads.' );

/*
 * 10. LifterLMS: a course with a section, two lessons and a quiz, and a membership.
 */

if ( class_exists( 'LLMS_Course' ) ) {

	$course_id = pbf_find( 'llms-course', 'course' );
	if ( ! $course_id ) {
		$course    = new LLMS_Course( 'new', 'Test course' );
		$course_id = $course->get( 'id' );
		update_post_meta( $course_id, '_pbf_test', 'llms-course' );

		$section = new LLMS_Section( 'new', 'Getting started' );
		$section->set( 'parent_course', $course_id );
		$section->set( 'order', 1 );

		foreach ( array( 'First lesson', 'Second lesson' ) as $order => $title ) {
			$lesson = new LLMS_Lesson( 'new', $title );
			$lesson->set( 'parent_course', $course_id );
			$lesson->set( 'parent_section', $section->get( 'id' ) );
			$lesson->set( 'order', $order + 1 );
			$lesson->set( 'content', $lorem );
			update_post_meta( $lesson->get( 'id' ), '_pbf_test', 'llms-lesson-' . ( $order + 1 ) );

			if ( 1 === $order ) {
				$quiz = new LLMS_Quiz( 'new', 'Test quiz' );
				$quiz->set( 'lesson_id', $lesson->get( 'id' ) );
				$lesson->set( 'quiz', $quiz->get( 'id' ) );
				$lesson->set( 'quiz_enabled', 'yes' );
				update_post_meta( $quiz->get( 'id' ), '_pbf_test', 'llms-quiz' );
			}
		}
	}
	wp_update_post(
		array(
			'ID'           => $course_id,
			'post_content' => $para,
			'post_status'  => 'publish',
		)
	);
	$quiz_id = pbf_find( 'llms-quiz', 'llms_quiz' );
	if ( $quiz_id ) {
		wp_update_post(
			array(
				'ID'          => $quiz_id,
				'post_status' => 'publish',
			)
		);
	}
	set_post_thumbnail( $course_id, $images['meadow'] );

	pbf_post(
		'llms-membership',
		array(
			'post_type'    => 'llms_membership',
			'post_title'   => 'Test membership',
			'post_content' => $para,
		)
	);
	pbf_log( 'LifterLMS: course with lessons and quiz, membership.' );
}

/*
 * 11. The Test Index page (private: only logged-in admins see it).
 */

pbf_post(
	'page-test-index',
	array(
		'post_type'    => 'page',
		'post_title'   => 'Test Index',
		'post_name'    => 'test-index',
		'post_status'  => 'private',
		'post_content' => '<!-- wp:shortcode -->[pbf_test_index]<!-- /wp:shortcode -->',
	),
	array( 'wpbf_options' => array( 'full-width', 'remove-title' ) )
);
pbf_log( 'Test Index: ' . home_url( '/test-index/' ) );

/*
 * 12. The main menu ("Main Menu", in the main menu location): every part of the test site, sorted by area.
 *     Rebuilt on every run; the menu itself (and so its location) stays the same.
 */

/**
 * Add a menu tree: array( title, url, children? ).
 *
 * @param int   $menu      The menu.
 * @param array $tree      The items.
 * @param int   $parent_id The parent item.
 */
function pbf_menu_tree( $menu, $tree, $parent_id = 0 ) {

	foreach ( $tree as $node ) {
		$id = pbf_menu_item( $menu, $node[0], $node[1], $parent_id );
		if ( ! empty( $node[2] ) ) {
			pbf_menu_tree( $menu, $node[2], $id );
		}
	}

}

/**
 * The URL of marked test content.
 *
 * @param string $key The marker.
 *
 * @return string The URL.
 */
function pbf_url( $key ) {

	$id = pbf_find( $key, array_values( get_post_types() ) );

	return $id ? get_permalink( $id ) : home_url( '/' );

}

/**
 * The URL of a product or download by its slug.
 *
 * @param string $slug      The slug.
 * @param string $post_type The post type.
 *
 * @return string The URL.
 */
function pbf_slug_url( $slug, $post_type ) {

	$post = get_page_by_path( $slug, OBJECT, $post_type );

	return $post ? get_permalink( $post ) : home_url( '/' );

}

$order     = function_exists( 'wc_get_orders' ) ? wc_get_orders(
	array(
		'type'  => 'shop_order',
		'limit' => 1,
	)
) : array();
$shop_cats = array();
foreach ( get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
	)
) as $term ) {
	$children = array();
	foreach ( get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $term->term_id,
			'hide_empty' => true,
		)
	) as $child ) {
		$children[] = array( $child->name, get_term_link( $child ) );
	}
	$shop_cats[] = array( $term->name, get_term_link( $term ), $children );
}
$edd_cats = array();
foreach ( array( 'graphics', 'guides', 'plugins', 'themes' ) as $slug ) {
	$term = get_term_by( 'slug', $slug, 'download_category' );
	if ( $term ) {
		$edd_cats[] = array( $term->name, get_term_link( $term ) );
	}
}

$main_menu = pbf_menu( 'main-menu', 'Main Menu' );

pbf_menu_tree(
	$main_menu,
	array(
		array(
			'Blog',
			$home . 'blog/',
			array(
				array(
					'Archives',
					'#',
					array(
						array( 'Category (with description)', get_category_link( $cat_sample ) ),
						array( 'Nested category', get_category_link( $cat_child ) ),
						array( 'Tag', get_tag_link( get_term_by( 'slug', 'design', 'post_tag' ) ) ),
						array( 'Author (with bio)', get_author_posts_url( $author_id ) ),
						array( 'Month', get_month_link( (int) gmdate( 'Y' ), (int) gmdate( 'm' ) ) ),
						array( 'Search results', $home . '?s=sample' ),
						array( 'Search: no results', $home . '?s=nothingfoundhere' ),
						array( '404 page', $home . 'this-page-does-not-exist/' ),
					),
				),
				array(
					'Posts',
					'#',
					array(
						array( 'Sticky', pbf_url( 'post-sticky' ) ),
						array( 'Password-protected (test)', pbf_url( 'post-password' ) ),
						array( 'Split into pages', pbf_url( 'post-paged' ) ),
						array( 'Very long title', pbf_url( 'post-long' ) ),
						array( 'By the second author', pbf_url( 'post-author' ) ),
						array( 'Hand-written excerpt', pbf_url( 'post-excerpt' ) ),
						array( 'Without image', pbf_url( 'post-no-image' ) ),
						array( 'Long discussion', pbf_url( 'post-comments' ) ),
						array( 'Comments closed', pbf_url( 'post-closed' ) ),
					),
				),
			),
		),
		array(
			'Pages',
			get_permalink( $parent_page ),
			array(
				array( 'Elements (front page)', $home ),
				array(
					'Page options',
					'#',
					array(
						array( 'Full width', pbf_url( 'page-full-width' ) ),
						array( 'Contained', pbf_url( 'page-contained' ) ),
						array( 'Custom width', pbf_url( 'page-custom-width' ) ),
						array( 'Without title', pbf_url( 'page-no-title' ) ),
						array( 'Without header and footer', pbf_url( 'page-no-header' ) ),
						array( 'Sidebar left', pbf_url( 'page-sidebar-left' ) ),
						array( 'Sidebar right', pbf_url( 'page-sidebar-right' ) ),
						array( 'With comments', pbf_url( 'page-comments' ) ),
						array( 'Split into pages', pbf_url( 'page-paged' ) ),
						array( 'Three levels deep', pbf_url( 'page-grandchild' ) ),
					),
				),
				array(
					'Premium',
					'#',
					array(
						array( 'Transparent header', pbf_url( 'page-transparent' ) ),
						array( 'Shortcodes', pbf_url( 'page-shortcodes' ) ),
						array( 'Custom Sections', pbf_url( 'page-sections' ) ),
						array( 'Custom header and footer', pbf_url( 'page-section-header' ) ),
					),
				),
				array(
					'LifterLMS',
					'#',
					array(
						array( 'Course catalog', $home . 'courses/' ),
						array( 'Course', pbf_url( 'llms-course' ) ),
						array( 'Lesson', pbf_url( 'llms-lesson-1' ) ),
						array( 'Lesson with quiz', pbf_url( 'llms-lesson-2' ) ),
						array( 'Membership', pbf_url( 'llms-membership' ) ),
					),
				),
			),
		),
		array(
			'Shop',
			$home . 'shop/',
			array(
				array( 'Categories', '#', $shop_cats ),
				array(
					'Shop pages',
					'#',
					array(
						array( 'Page 2', $home . 'shop/page/2/' ),
						array( 'Sorted by price', $home . 'shop/?orderby=price' ),
						array( 'Filtered by price ($10–$20)', $home . 'shop/?min_price=10&max_price=20' ),
						array( 'Tag: Gift Ideas', $home . 'product-tag/gift-ideas/' ),
						array( 'Search: hoodie', $home . '?s=hoodie&post_type=product' ),
						array( 'Search: no results', $home . '?s=zzzz&post_type=product' ),
					),
				),
				array(
					'Products',
					'#',
					array(
						array( 'Simple (Cap)', pbf_slug_url( 'cap', 'product' ) ),
						array( 'On sale (Belt)', pbf_slug_url( 'belt', 'product' ) ),
						array( 'Out of stock (Beanie with Logo)', pbf_slug_url( 'beanie-with-logo', 'product' ) ),
						array( 'Downloadable, with reviews (Album)', pbf_slug_url( 'album', 'product' ) ),
						array( 'Variable (V-Neck T-Shirt)', pbf_slug_url( 'v-neck-t-shirt', 'product' ) ),
						array( 'Variable, out of stock, upsells (Hoodie)', pbf_slug_url( 'hoodie', 'product' ) ),
						array( 'Grouped (Logo Collection)', pbf_slug_url( 'logo-collection', 'product' ) ),
						array( 'External (WordPress Pennant)', pbf_slug_url( 'wordpress-pennant', 'product' ) ),
					),
				),
				array(
					'Cart and checkout',
					'#',
					array_filter(
						array(
							array( 'Cart (blocks)', $home . 'cart/' ),
							array( 'Cart (classic)', $home . 'classic-cart/' ),
							array( 'Checkout (blocks)', $home . 'checkout/' ),
							array( 'Checkout (classic)', $home . 'classic-checkout/' ),
							$order ? array( 'Order received', $order[0]->get_checkout_order_received_url() ) : null,
							array( 'Woo blocks', $home . 'woo-blocks/' ),
						)
					),
				),
				array(
					'My Account',
					$home . 'my-account/',
					array_filter(
						array(
							array( 'Dashboard', $home . 'my-account/' ),
							array( 'Orders', $home . 'my-account/orders/' ),
							$order ? array( 'View order', $order[0]->get_view_order_url() ) : null,
							array( 'Downloads', $home . 'my-account/downloads/' ),
							array( 'Addresses', $home . 'my-account/edit-address/' ),
							array( 'Billing address', $home . 'my-account/edit-address/billing/' ),
							array( 'Account details', $home . 'my-account/edit-account/' ),
							array( 'Lost password (logged out)', $home . 'my-account/lost-password/' ),
						)
					),
				),
			),
		),
		array(
			'EDD',
			$home . 'downloads/',
			array(
				array( 'Categories', '#', $edd_cats ),
				array(
					'Downloads',
					'#',
					array(
						array( 'Several prices (Plugin License)', pbf_slug_url( 'plugin-license', 'download' ) ),
						array( 'Icon Pack', pbf_slug_url( 'icon-pack', 'download' ) ),
						array( 'Starter Theme Kit', pbf_slug_url( 'starter-theme-kit', 'download' ) ),
						array( 'Free (Free Checklist)', pbf_slug_url( 'free-checklist', 'download' ) ),
					),
				),
				array(
					'Checkout',
					$home . 'checkout-2/',
					array(
						array( 'Checkout', $home . 'checkout-2/' ),
						array( 'Confirmation', $home . 'checkout-2/confirmation/' ),
						array( 'Receipt', $home . 'checkout-2/receipt/' ),
						array( 'Transaction failed', $home . 'checkout-2/transaction-failed/' ),
					),
				),
				array(
					'Account',
					'#',
					array(
						array( 'Login', $home . 'login/' ),
						array( 'Register', $home . 'register/' ),
						array( 'Profile', $home . 'profile/' ),
						array( 'Order history', $home . 'checkout-2/order-history/' ),
						array( 'Download history', $home . 'download-history/' ),
					),
				),
				array(
					'Blocks and shortcodes',
					'#',
					array(
						array( 'Downloads grid (block)', $home . 'downloads-grid/' ),
						array( 'Downloads grid (shortcode)', $home . 'downloads-list/' ),
						array( 'Buy buttons', $home . 'buy-buttons/' ),
						array( 'Cart widgets', $home . 'cart-widgets/' ),
					),
				),
			),
		),
		array( 'Test Index', pbf_url( 'page-test-index' ) ),
	)
);
pbf_log( 'Main menu: rebuilt (Blog, Pages, Shop, EDD, Test Index).' );

flush_rewrite_rules();
pbf_log( 'Done.' );
