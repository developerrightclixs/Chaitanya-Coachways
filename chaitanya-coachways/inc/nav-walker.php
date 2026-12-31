<?php
/**
 * Navigation walkers.
 *
 * The approved design renders the primary nav as a flex row of bare anchors
 * inside .cc-nav — no list markup — and marks the current item with
 * aria-current="page" rather than a class. These walkers reproduce that exactly
 * so assets/css/style.css needs no WordPress-specific selectors.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Flat anchor walker for .cc-nav and .cc-drawer__nav.
 */
class CC_Flat_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Index used to drive the drawer's staggered reveal (--i).
	 *
	 * @var int
	 */
	protected $index = 0;

	/**
	 * No list wrappers — the container is a flex parent.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * No list wrappers.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Render one anchor.
	 *
	 * @param string   $output Run-time output passed by reference.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth of the item.
	 * @param stdClass $args   Menu arguments.
	 * @param int      $id     Menu item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		// The design has no dropdowns; deeper levels are flattened out.
		if ( $depth > 0 ) {
			return;
		}

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$current = in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current_page_item', $classes, true )
			|| in_array( 'current-menu-ancestor', $classes, true );

		$atts = array(
			'href'         => ! empty( $item->url ) ? $item->url : '',
			'title'        => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'target'       => ! empty( $item->target ) ? $item->target : '',
			'rel'          => ! empty( $item->xfn ) ? $item->xfn : '',
			'aria-current' => $current ? 'page' : '',
			'style'        => '--i:' . $this->index,
		);

		if ( '_blank' === $atts['target'] && empty( $atts['rel'] ) ) {
			$atts['rel'] = 'noopener';
		}

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' === $value || false === $value ) {
				continue;
			}
			$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
			$attributes .= ' ' . $attr . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= '<a' . $attributes . '>' . esc_html( $title ) . '</a>';

		++$this->index;
	}

	/**
	 * No closing list item.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/**
 * Render a menu as flat anchors, with a sensible fallback before menus exist.
 *
 * @param string $location Registered menu location.
 */
function cc_flat_menu( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'items_wrap'     => '%3$s',
				'depth'          => 1,
				'walker'         => new CC_Flat_Nav_Walker(),
				'fallback_cb'    => false,
			)
		);
		return;
	}

	cc_fallback_menu();
}

/**
 * Fallback nav: top-level pages, so a fresh install is never menu-less.
 */
function cc_fallback_menu() {
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'parent'      => 0,
			'number'      => 6,
		)
	);

	if ( empty( $pages ) ) {
		printf(
			'<a href="%s" aria-current="page">%s</a>',
			esc_url( home_url( '/' ) ),
			esc_html__( 'Home', 'chaitanya-coachways' )
		);
		return;
	}

	$i = 0;
	foreach ( $pages as $page ) {
		printf(
			'<a href="%s"%s style="--i:%d">%s</a>',
			esc_url( get_permalink( $page->ID ) ),
			is_page( $page->ID ) ? ' aria-current="page"' : '',
			(int) $i,
			esc_html( get_the_title( $page->ID ) )
		);
		++$i;
	}
}

/**
 * Footer list walker — keeps the <ul class="cc-footer__list"> shape.
 */
function cc_footer_menu( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => 'cc-footer__list',
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);
}
