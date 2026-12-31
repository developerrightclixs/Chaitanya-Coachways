<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports.
 *
 * Content width is 1300px to match --cc-maxw in assets/css/style.css and the
 * Content Width set on the Elementor kit, so Gutenberg, Elementor and the
 * native templates all agree on one measure.
 */
function cc_theme_setup() {
	load_theme_textdomain( 'chaitanya-coachways', CC_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	// The mark is an inline SVG in the header; a custom logo replaces the
	// wordmark lockup when one is set in the Customizer.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 44,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'         => esc_html__( 'Primary (header)', 'chaitanya-coachways' ),
			'mobile'          => esc_html__( 'Mobile drawer', 'chaitanya-coachways' ),
			'footer-company'  => esc_html__( 'Footer — Company', 'chaitanya-coachways' ),
			'footer-services' => esc_html__( 'Footer — Services', 'chaitanya-coachways' ),
			'footer-legal'    => esc_html__( 'Footer — Legal', 'chaitanya-coachways' ),
		)
	);

	add_image_size( 'cc-card', 760, 560, true );
	add_image_size( 'cc-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'cc_theme_setup' );

/**
 * Put the slogan in the browser title of every page.
 *
 * Home leads with it ("Every Town & Village – Chaitanya Coachways Inc.");
 * other pages end with it. The site name itself stays the company name, which
 * the footer copyright line and the schema also use.
 *
 * @param array $parts Document title parts.
 * @return array
 */
function cc_document_title_parts( $parts ) {
	$slogan = cc_slogan();

	if ( '' === $slogan ) {
		return $parts;
	}

	if ( is_front_page() ) {
		$parts['title']   = $slogan;
		$parts['tagline'] = get_bloginfo( 'name', 'display' );

		return $parts;
	}

	unset( $parts['tagline'] );
	$parts['tagline'] = $slogan;

	return $parts;
}
add_filter( 'document_title_parts', 'cc_document_title_parts' );

/**
 * Content width.
 */
function cc_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'cc_content_width', 1300 );
}
add_action( 'after_setup_theme', 'cc_content_width', 0 );

/**
 * Widget areas. The footer columns are menus by default; these let the client
 * drop arbitrary widgets alongside them without touching templates.
 */
function cc_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Blog sidebar', 'chaitanya-coachways' ),
			'id'            => 'cc-blog-sidebar',
			'description'   => esc_html__( 'Shown beside single posts and the blog archive.', 'chaitanya-coachways' ),
			'before_widget' => '<section id="%1$s" class="cc-swidget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'cc_widgets_init' );

/**
 * Body classes.
 *
 * `has-dark-hero` inverts the logo and burger over a photographic page hero —
 * the same flag the static build set by hand on five pages. Here it is driven
 * by the page having a featured image, and is filterable.
 */
function cc_body_classes( $classes ) {
	if ( cc_has_dark_hero() ) {
		$classes[] = 'has-dark-hero';
	}

	if ( ! is_active_sidebar( 'cc-blog-sidebar' ) ) {
		$classes[] = 'cc-no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'cc_body_classes' );

/**
 * Excerpt presentation.
 */
add_filter( 'excerpt_length', function () { return 28; }, 999 );
add_filter( 'excerpt_more', function () { return '&hellip;'; } );

/**
 * Let the editor inherit the front-end measure.
 */
add_filter( 'block_editor_settings_all', function ( $settings ) {
	$settings['maxWidth'] = 1300;
	return $settings;
} );
