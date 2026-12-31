<?php
/**
 * Styles and scripts.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end assets.
 *
 * Versions are filemtime-based in debug so cache busting is automatic while
 * the client's caching plugin still gets a stable string in production.
 */
function cc_enqueue_assets() {
	$css = '/assets/css/style.css';
	$js  = '/assets/js/main.js';

	wp_enqueue_style(
		'cc-fonts',
		'https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..700;1,400&family=Playfair+Display:ital,wght@0,400..600;1,400..600&display=swap',
		array(),
		null
	);

	// Hobo Std (Adobe Fonts web project) — the lettering used on the coaches.
	wp_enqueue_style( 'cc-brand-font', 'https://use.typekit.net/awb5qfo.css', array(), null );

	wp_enqueue_style( 'cc-style', CC_THEME_URI . $css, array( 'cc-fonts', 'cc-brand-font' ), cc_asset_version( $css ) );

	// The WordPress theme header file, loaded after the design system so its
	// core-class overrides win.
	wp_enqueue_style( 'cc-theme', get_stylesheet_uri(), array( 'cc-style' ), CC_THEME_VERSION );

	wp_enqueue_script( 'cc-main', CC_THEME_URI . $js, array(), cc_asset_version( $js ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'cc_enqueue_assets' );

/**
 * Preconnect to the font hosts.
 *
 * Dropped automatically if Elementor's "Google Fonts: Local" option is on,
 * since nothing is then fetched from fonts.gstatic.com.
 */
function cc_resource_hints( $hints, $relation ) {
	if ( 'preconnect' !== $relation || ! wp_style_is( 'cc-fonts', 'enqueued' ) ) {
		return $hints;
	}

	$hints[] = array( 'href' => 'https://fonts.googleapis.com' );
	$hints[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);

	return $hints;
}
add_filter( 'wp_resource_hints', 'cc_resource_hints', 10, 2 );

/**
 * Asset version — filemtime while developing, theme version in production.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function cc_asset_version( $relative_path ) {
	if ( ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG ) {
		return CC_THEME_VERSION;
	}

	$file = CC_THEME_DIR . $relative_path;

	return file_exists( $file ) ? (string) filemtime( $file ) : CC_THEME_VERSION;
}

/**
 * Editor styles so Gutenberg previews the brand type.
 */
function cc_editor_assets() {
	add_editor_style( 'assets/css/style.css' );
}
add_action( 'after_setup_theme', 'cc_editor_assets' );

/**
 * Lotus favicon fallback.
 *
 * WordPress emits its own icon links once a Site Icon is set under Customize →
 * Site Identity, and that always wins. Until the client uploads one, ship the
 * theme's lotus mark so tabs, bookmarks and home-screen shortcuts are branded
 * rather than falling back to the host's default.
 */
function cc_favicon_fallback() {
	if ( has_site_icon() ) {
		return;
	}

	$img = CC_THEME_URI . '/assets/img/';

	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $img . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $img . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'apple-touch-icon.png' ) );
	printf( '<meta name="theme-color" content="%s">' . "\n", esc_attr( '#1D4938' ) );
}
add_action( 'wp_head', 'cc_favicon_fallback', 2 );
