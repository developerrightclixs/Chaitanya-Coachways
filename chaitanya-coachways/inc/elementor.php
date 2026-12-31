<?php
/**
 * Elementor integration.
 *
 * The theme ships native PHP templates for every view, and registers the four
 * core Elementor Theme Builder locations on top of them. Where Elementor Pro
 * has a published template for a location, that template renders and the PHP
 * fallback stands down; with free Elementor — or no Elementor at all — the PHP
 * templates carry the site. Nothing here is required for the site to work.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the core Theme Builder locations (header, footer, single, archive).
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager Locations manager.
 */
function cc_register_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'cc_register_elementor_locations' );

/**
 * Is Elementor active?
 *
 * @return bool
 */
function cc_elementor_active() {
	return did_action( 'elementor/loaded' ) > 0;
}

/**
 * Was this post built in the Elementor editor?
 *
 * Used to suppress the theme's own page hero and content wrapper so an
 * Elementor layout owns the full page without fighting native markup.
 *
 * @param int|null $post_id Post ID, defaults to current.
 * @return bool
 */
function cc_built_with_elementor( $post_id = null ) {
	if ( ! cc_elementor_active() ) {
		return false;
	}

	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	$document = \Elementor\Plugin::$instance->documents->get( $post_id );

	return $document && $document->is_built_with_elementor();
}

/**
 * Seed the Elementor kit with the brand's design tokens.
 *
 * Runs once on theme activation. It mirrors the tokens at the top of
 * assets/css/style.css into Global Colors, Global Fonts and the layout
 * settings, so widgets dropped on a page inherit the brand instead of
 * Elementor's defaults. Existing kit values are never overwritten — if the
 * client has already set globals, this is a no-op.
 */
function cc_seed_elementor_kit() {
	if ( ! cc_elementor_active() ) {
		return;
	}

	$kit_id = (int) get_option( 'elementor_active_kit' );

	if ( ! $kit_id || 'publish' !== get_post_status( $kit_id ) ) {
		return;
	}

	$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	$settings = is_array( $settings ) ? $settings : array();

	// Respect a kit the client has already configured.
	if ( ! empty( $settings['cc_seeded'] ) ) {
		return;
	}

	$settings['system_colors'] = array(
		array(
			'_id'   => 'primary',
			'title' => __( 'Green', 'chaitanya-coachways' ),
			'color' => '#1D4938',
		),
		array(
			'_id'   => 'secondary',
			'title' => __( 'Amber', 'chaitanya-coachways' ),
			'color' => '#F2A007',
		),
		array(
			'_id'   => 'text',
			'title' => __( 'Ink', 'chaitanya-coachways' ),
			'color' => '#1A1A16',
		),
		array(
			'_id'   => 'accent',
			'title' => __( 'Sand', 'chaitanya-coachways' ),
			'color' => '#F0E6D3',
		),
	);

	$settings['custom_colors'] = array(
		array(
			'_id'   => 'cccream',
			'title' => __( 'Cream', 'chaitanya-coachways' ),
			'color' => '#F9F4E9',
		),
		array(
			'_id'   => 'ccmuted',
			'title' => __( 'Muted', 'chaitanya-coachways' ),
			'color' => '#6E675A',
		),
	);

	$settings['system_typography'] = array(
		array(
			'_id'                     => 'primary',
			'title'                   => __( 'Display — Hobo', 'chaitanya-coachways' ),
			'typography_typography'   => 'custom',
			'typography_font_family'  => 'hobo-std',
			'typography_font_weight'  => '400',
		),
		array(
			'_id'                     => 'secondary',
			'title'                   => __( 'UI — Figtree', 'chaitanya-coachways' ),
			'typography_typography'   => 'custom',
			'typography_font_family'  => 'Figtree',
			'typography_font_weight'  => '400',
		),
		array(
			'_id'                     => 'text',
			'title'                   => __( 'Body — Figtree', 'chaitanya-coachways' ),
			'typography_typography'   => 'custom',
			'typography_font_family'  => 'Figtree',
			'typography_font_weight'  => '400',
		),
		array(
			'_id'                     => 'accent',
			'title'                   => __( 'Accent — Figtree 600', 'chaitanya-coachways' ),
			'typography_typography'   => 'custom',
			'typography_font_family'  => 'Figtree',
			'typography_font_weight'  => '600',
		),
	);

	// Layout — matches --cc-maxw and the build's breakpoints exactly.
	$settings['container_width'] = array(
		'unit' => 'px',
		'size' => 1300,
	);
	$settings['viewport_tablet'] = 1024;
	$settings['viewport_mobile'] = 767;

	$settings['cc_seeded'] = time();

	update_post_meta( $kit_id, '_elementor_page_settings', $settings );

	// Force Elementor to regenerate the kit CSS with the new globals.
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
add_action( 'after_switch_theme', 'cc_seed_elementor_kit', 20 );

/**
 * Move an already-seeded kit's heading font from Playfair to Hobo, once.
 *
 * Only touches the Primary slot, and only while it still holds the value this
 * theme seeded, so a font the client picked themselves is left alone.
 */
function cc_upgrade_kit_heading_font() {
	if ( get_option( 'cc_kit_hobo_done' ) || ! cc_elementor_active() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$kit_id   = (int) get_option( 'elementor_active_kit' );
	$settings = $kit_id ? get_post_meta( $kit_id, '_elementor_page_settings', true ) : array();

	if ( ! is_array( $settings ) || empty( $settings['cc_seeded'] ) || empty( $settings['system_typography'] ) || ! is_array( $settings['system_typography'] ) ) {
		return;
	}

	$changed = false;

	foreach ( $settings['system_typography'] as $i => $font ) {
		if ( isset( $font['_id'], $font['typography_font_family'] ) && 'primary' === $font['_id'] && 'Playfair Display' === $font['typography_font_family'] ) {
			$settings['system_typography'][ $i ]['title']                  = __( 'Display — Hobo', 'chaitanya-coachways' );
			$settings['system_typography'][ $i ]['typography_font_family'] = 'hobo-std';
			$settings['system_typography'][ $i ]['typography_font_weight'] = '400';
			$changed = true;
		}
	}

	if ( $changed ) {
		update_post_meta( $kit_id, '_elementor_page_settings', $settings );

		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}

	update_option( 'cc_kit_hobo_done', 1 );
}
add_action( 'admin_init', 'cc_upgrade_kit_heading_font' );

/**
 * Elementor's "Full Width" and "Canvas" page templates already bypass the
 * theme's container. This keeps the brand background on Canvas pages, which
 * otherwise render on plain white.
 */
function cc_canvas_background() {
	if ( ! cc_elementor_active() ) {
		return;
	}

	$template = get_page_template_slug();

	if ( 'elementor_canvas' !== $template ) {
		return;
	}

	echo '<style id="cc-canvas-bg">body.elementor-template-canvas{background:var(--cc-cream);color:var(--cc-ink)}</style>';
}
add_action( 'wp_head', 'cc_canvas_background', 20 );

/**
 * Tell Elementor the theme handles its own typography and colours, so the
 * "Default Colors / Default Fonts" kit options do not double-apply over the
 * stylesheet. Only set on first activation; the client can change it after.
 */
function cc_elementor_experiments() {
	if ( ! cc_elementor_active() ) {
		return;
	}

	if ( get_option( 'cc_elementor_defaults_set' ) ) {
		return;
	}

	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'cc_elementor_defaults_set', 1 );
}
add_action( 'after_switch_theme', 'cc_elementor_experiments', 21 );

/**
 * Admin notice pointing at the setup steps, dismissible.
 */
function cc_setup_notice() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'cc_setup_notice_dismissed' ) ) {
		return;
	}

	if ( isset( $_GET['cc-dismiss-setup'] ) && check_admin_referer( 'cc_dismiss_setup' ) ) {
		update_option( 'cc_setup_notice_dismissed', 1 );
		return;
	}

	$url = wp_nonce_url( add_query_arg( 'cc-dismiss-setup', '1' ), 'cc_dismiss_setup' );

	echo '<div class="notice notice-success"><p><strong>Chaitanya Coachways theme is live.</strong> All pages, menus and the homepage were set up on activation — <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">view the site</a>. Nothing else is required. When you are ready, confirm the phone and email under <em>Appearance → Customize → Business details</em>. <a href="' . esc_url( $url ) . '">Dismiss</a></p></div>';
}
add_action( 'admin_notices', 'cc_setup_notice' );

/**
 * List Hobo Std in Elementor's font picker, including the free version.
 *
 * The font file itself is loaded by cc_enqueue_assets().
 */
function cc_elementor_font_group( $groups ) {
	$groups['cc-brand'] = __( 'Chaitanya Coachways', 'chaitanya-coachways' );
	return $groups;
}
add_filter( 'elementor/fonts/groups', 'cc_elementor_font_group' );

function cc_elementor_brand_font( $fonts ) {
	$fonts['hobo-std'] = 'cc-brand';
	return $fonts;
}
add_filter( 'elementor/fonts/additional_fonts', 'cc_elementor_brand_font' );
