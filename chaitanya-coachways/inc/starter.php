<?php
/**
 * Starter scaffold.
 *
 * Builds the static build's page tree and its five menus. This runs once,
 * automatically, on theme activation (see cc_auto_install), and is also
 * exposed under Appearance → Chaitanya Setup for recovery.
 *
 * It is conservative throughout:
 *  - never touches a page that already exists at the same slug
 *  - never overwrites an existing menu
 *  - creates pages published but empty, so each one renders the design
 *    shipped in content/<slug>.php until somebody edits it
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * The page tree from the static build.
 *
 * @return array
 */
function cc_starter_pages() {
	return array(
		'home'        => array( 'title' => 'Home' ),
		'about'       => array( 'title' => 'About Us' ),
		'services'    => array( 'title' => 'Services' ),
		'charter-bus' => array( 'title' => 'Charter Bus' ),
		'shuttle-bus' => array( 'title' => 'Shuttle Bus' ),
		'tours'       => array( 'title' => 'Tours' ),
		'festivals'   => array( 'title' => 'Festival Coaches' ),
		'gallery'     => array( 'title' => 'Gallery' ),
		'pricing'     => array( 'title' => 'Pricing' ),
		'blog'        => array( 'title' => 'Blog' ),
		'blog-single' => array( 'title' => 'Tournament travel: a checklist for team managers' ),
		'contact'     => array( 'title' => 'Contact' ),
		'payment'     => array( 'title' => 'Payment' ),
		'terms'       => array( 'title' => 'Terms & Conditions' ),
		'privacy'     => array( 'title' => 'Privacy Policy' ),
	);
}

/**
 * The menus and the slugs they contain.
 *
 * @return array
 */
function cc_starter_menus() {
	// Labels are explicit so the nav reads as the design does ("About", not the
	// page title "About Us"), and so renaming a page never reflows the header.
	return array(
		'primary'         => array(
			'name'  => 'Primary',
			'items' => array(
				'home'     => 'Home',
				'about'    => 'About',
				'services' => 'Services',
				'gallery'  => 'Gallery',
				'pricing'  => 'Pricing',
				'blog'     => 'Blog',
			),
		),
		'mobile'          => array(
			'name'  => 'Mobile drawer',
			'items' => array(
				'home'     => 'Home',
				'about'    => 'About',
				'services' => 'Services',
				'gallery'  => 'Gallery',
				'pricing'  => 'Pricing',
				'blog'     => 'Blog',
				'contact'  => 'Get a Quote',
			),
		),
		'footer-company'  => array(
			'name'  => 'Footer — Company',
			'items' => array(
				'about'    => 'About Us',
				'services' => 'Services',
				'gallery'  => 'Gallery',
				'pricing'  => 'Pricing',
				'blog'     => 'Blog',
			),
		),
		'footer-services' => array(
			'name'  => 'Footer — Services',
			'items' => array(
				'charter-bus' => 'Charter Bus',
				'shuttle-bus' => 'Shuttle Bus',
				'tours'       => 'Tours',
				'festivals'   => 'Festival Coaches',
				'payment'     => 'Payment',
			),
		),
		'footer-legal'    => array(
			'name'  => 'Footer — Legal',
			'items' => array(
				'terms'   => 'Terms & Conditions',
				'privacy' => 'Privacy Policy',
			),
		),
	);
}

/**
 * Install the site on theme activation.
 *
 * The client asked for upload-and-go, so this runs automatically: every page
 * from the approved build is created, the five menus are built and assigned,
 * and the front page is set. Each page starts empty and renders the design
 * shipped in content/<slug>.php until someone edits it.
 *
 * It is idempotent — an existing page, menu or setting is never touched — and
 * it marks itself done so it never runs twice on the same install.
 */
function cc_auto_install() {
	if ( get_option( 'cc_installed' ) ) {
		return;
	}

	cc_run_starter();

	cc_name_site_if_placeholder();

	// Static front page, so the homepage design renders instead of a post list.
	// Refresh: cc_run_starter() just created these, and the miss from its own
	// existence check is still cached.
	$home = cc_find_page( 'home', true );

	if ( $home && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $home->ID );
	}

	// Pretty permalinks — the shipped links resolve through get_permalink(),
	// but /about/ reads far better than /?page_id=12 in a client demo.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( false );
	}

	update_option( 'cc_installed', CC_THEME_VERSION );
}
add_action( 'after_switch_theme', 'cc_auto_install', 5 );

/**
 * Name the site, but only while it still carries a host or WordPress
 * placeholder — never clobber a title somebody chose deliberately.
 */
function cc_name_site_if_placeholder() {
	$placeholders = array( '', 'my website', 'my site', 'my blog', 'site title', 'wordpress site', 'my wordpress website', 'just another wordpress site' );

	if ( in_array( strtolower( trim( (string) get_option( 'blogname' ) ) ), $placeholders, true ) ) {
		update_option( 'blogname', 'Chaitanya Coachways Inc.' );
	}

	if ( in_array( strtolower( trim( (string) get_option( 'blogdescription' ) ) ), $placeholders, true ) ) {
		update_option( 'blogdescription', 'Charter bus, shuttle bus and tour services from Calgary, Alberta.' );
	}
}

/**
 * Apply data-level fixes when the theme is updated in place.
 *
 * Activation hooks do not fire when an already-active theme is re-uploaded, so
 * anything stored in the database — menu item labels, the site title — would
 * otherwise stay as the previous version wrote it. This brings those forward
 * once per version, and never touches page content.
 */
function cc_maybe_upgrade() {
	$installed = get_option( 'cc_installed' );

	// No install marker means activation has not run yet; leave it to that.
	if ( ! $installed ) {
		return;
	}

	if ( version_compare( (string) $installed, CC_THEME_VERSION, '>=' ) ) {
		return;
	}

	cc_name_site_if_placeholder();
	cc_repair_menu_labels();

	if ( version_compare( (string) $installed, '1.1.0', '<' ) ) {
		cc_upgrade_110();
	}

	if ( version_compare( (string) $installed, '1.2.0', '<' ) ) {
		cc_upgrade_120();
	}

	update_option( 'cc_installed', CC_THEME_VERSION );
}
add_action( 'admin_init', 'cc_maybe_upgrade' );

/**
 * 1.1.0 — client revision round two.
 *
 *  - The slogan became "Every town. Every village." A saved Customizer value
 *    that still reads the old wording is brought forward; anything the client
 *    typed themselves is left alone.
 *  - The new Festival Coaches page (/festivals/) is created if missing.
 */
function cc_upgrade_110() {
	$slogan = get_theme_mod( 'cc_slogan', null );

	if ( is_string( $slogan ) && 'every town. every state.' === strtolower( trim( $slogan ) ) ) {
		set_theme_mod( 'cc_slogan', 'Every town. Every village.' );
	}

	if ( ! cc_find_page( 'festivals', true ) ) {
		$pages = cc_starter_pages();

		wp_insert_post(
			array(
				'post_title'   => $pages['festivals']['title'],
				'post_name'    => 'festivals',
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);
	}
}

/**
 * 1.2.0 — the slogan became "Every Town & Village".
 *
 * As above: a saved value that still reads the old wording is brought forward,
 * anything the client typed themselves is left alone.
 */
function cc_upgrade_120() {
	$slogan = get_theme_mod( 'cc_slogan', null );

	if ( is_string( $slogan ) && 'every town. every village.' === strtolower( trim( $slogan ) ) ) {
		set_theme_mod( 'cc_slogan', 'Every Town & Village' );
	}
}

/**
 * Re-label existing menu items to match the design.
 *
 * Only touches items whose label still equals the linked page's title — the
 * sign that nobody has renamed it by hand.
 */
function cc_repair_menu_labels() {
	foreach ( cc_starter_menus() as $menu ) {
		$object = wp_get_nav_menu_object( $menu['name'] );

		if ( ! $object ) {
			continue;
		}

		$items = wp_get_nav_menu_items( $object->term_id );

		if ( ! $items ) {
			continue;
		}

		foreach ( $items as $item ) {
			$page = get_post( (int) $item->object_id );

			if ( ! $page ) {
				continue;
			}

			$slug = $page->post_name;

			if ( ! isset( $menu['items'][ $slug ] ) ) {
				continue;
			}

			$wanted = $menu['items'][ $slug ];

			// Leave anything the client has renamed themselves.
			if ( $item->title !== $page->post_title && $item->title !== $wanted ) {
				continue;
			}

			if ( $item->title === $wanted ) {
				continue;
			}

			wp_update_nav_menu_item(
				(int) $object->term_id,
				(int) $item->ID,
				array(
					'menu-item-object-id' => (int) $item->object_id,
					'menu-item-object'    => $item->object,
					'menu-item-type'      => $item->type,
					'menu-item-title'     => $wanted,
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => (int) $item->menu_item_parent,
					'menu-item-position'  => (int) $item->menu_order,
				)
			);
		}
	}
}

/**
 * Register the setup screen.
 */
function cc_starter_menu_page() {
	add_theme_page(
		__( 'Chaitanya Setup', 'chaitanya-coachways' ),
		__( 'Chaitanya Setup', 'chaitanya-coachways' ),
		'edit_theme_options',
		'cc-setup',
		'cc_starter_screen'
	);
}
add_action( 'admin_menu', 'cc_starter_menu_page' );

/**
 * Render the setup screen.
 */
function cc_starter_screen() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$ran = false;

	if ( isset( $_POST['cc_run_starter'] ) && check_admin_referer( 'cc_run_starter' ) ) {
		$report = cc_run_starter();
		$ran    = true;
	}

	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Chaitanya Coachways — setup', 'chaitanya-coachways' ); ?></h1>

		<?php if ( $ran ) : ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Done.', 'chaitanya-coachways' ); ?></strong></p>
			<ul style="list-style:disc;margin-left:20px">
				<?php foreach ( $report as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
			</div>
		<?php endif; ?>

		<p><?php esc_html_e( 'This already ran automatically when the theme was activated — the site is complete and nothing here is required. Use the button only to recreate something you have since deleted; anything that still exists is left untouched.', 'chaitanya-coachways' ); ?></p>

		<h2><?php esc_html_e( 'What it creates', 'chaitanya-coachways' ); ?></h2>
		<ul style="list-style:disc;margin-left:20px">
			<?php foreach ( cc_starter_pages() as $slug => $page ) : ?>
				<li>
					<code>/<?php echo esc_html( $slug ); ?></code> — <?php echo esc_html( $page['title'] ); ?>
					<?php
					$exists = cc_find_page( $slug );
					if ( $exists ) {
						echo ' <em>(' . esc_html__( 'already exists — will be skipped', 'chaitanya-coachways' ) . ')</em>';
					}
					?>
				</li>
			<?php endforeach; ?>
		</ul>

		<form method="post">
			<?php wp_nonce_field( 'cc_run_starter' ); ?>
			<p>
				<button type="submit" name="cc_run_starter" value="1" class="button button-primary">
					<?php esc_html_e( 'Create pages and menus', 'chaitanya-coachways' ); ?>
				</button>
			</p>
		</form>

		<h2><?php esc_html_e( 'Optional, whenever you like', 'chaitanya-coachways' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'Appearance → Customize → Business details: confirm phone, email and address (they feed every page at once).', 'chaitanya-coachways' ); ?></li>
			<li><?php esc_html_e( 'Appearance → Customize → Social links: add real profile URLs to show the footer icons.', 'chaitanya-coachways' ); ?></li>
			<li><?php esc_html_e( 'Edit any page in Elementor or the block editor — your version replaces the shipped design for that page only.', 'chaitanya-coachways' ); ?></li>
		</ol>
	</div>
	<?php
}

/**
 * Create the pages and menus.
 *
 * @return array Human-readable report lines.
 */
function cc_run_starter() {
	$report = array();
	$ids    = array();

	// Pass one: create every page. The tree is flat, matching the static
	// build's URLs (/charter-bus/, not /services/charter-bus/).
	foreach ( cc_starter_pages() as $slug => $page ) {
		$existing = cc_find_page( $slug );

		if ( $existing ) {
			$ids[ $slug ] = (int) $existing->ID;
			/* translators: %s: page slug. */
			$report[] = sprintf( __( 'Skipped /%s — already exists.', 'chaitanya-coachways' ), $slug );
			continue;
		}

		$id = wp_insert_post(
			array(
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => '',
			),
			true
		);

		if ( is_wp_error( $id ) ) {
			/* translators: 1: page slug, 2: error message. */
			$report[] = sprintf( __( 'Failed /%1$s — %2$s', 'chaitanya-coachways' ), $slug, $id->get_error_message() );
			continue;
		}

		$ids[ $slug ] = (int) $id;
		/* translators: %s: page slug. */
		$report[] = sprintf( __( 'Created /%s', 'chaitanya-coachways' ), $slug );
	}

	// Pass two: menus.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations = is_array( $locations ) ? $locations : array();

	foreach ( cc_starter_menus() as $location => $menu ) {
		$existing = wp_get_nav_menu_object( $menu['name'] );

		if ( $existing ) {
			$locations[ $location ] = (int) $existing->term_id;
			/* translators: %s: menu name. */
			$report[] = sprintf( __( 'Skipped menu "%s" — already exists.', 'chaitanya-coachways' ), $menu['name'] );
			continue;
		}

		$menu_id = wp_create_nav_menu( $menu['name'] );

		if ( is_wp_error( $menu_id ) ) {
			/* translators: 1: menu name, 2: error message. */
			$report[] = sprintf( __( 'Failed menu "%1$s" — %2$s', 'chaitanya-coachways' ), $menu['name'], $menu_id->get_error_message() );
			continue;
		}

		foreach ( $menu['items'] as $slug => $label ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}

			wp_update_nav_menu_item(
				(int) $menu_id,
				0,
				array(
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-title'     => $label,
					'menu-item-status'    => 'publish',
				)
			);
		}

		$locations[ $location ] = (int) $menu_id;
		/* translators: %s: menu name. */
		$report[] = sprintf( __( 'Created menu "%s"', 'chaitanya-coachways' ), $menu['name'] );
	}

	set_theme_mod( 'nav_menu_locations', $locations );

	return $report;
}
