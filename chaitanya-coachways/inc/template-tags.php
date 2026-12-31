<?php
/**
 * Template helpers.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Business details, Customizer-backed.
 *
 * In the static build the phone, email and address were hard-coded on every
 * page — the email alone appeared 69 times. Routing them through here means the
 * client changes them once under Appearance → Customize → Business details.
 *
 * @param string $key phone|phone_display|email|street|city|hours.
 * @return string
 */
function cc_detail( $key ) {
	$defaults = array(
		'phone'         => '+14038508446',
		'phone_display' => '403-850-8446',
		'email'         => 'kuehndavid108@gmail.com',
		'street'        => '134 Royal Birkdale Cres. NW',
		'city'          => 'Calgary, Alberta',
		'hours'         => 'Call dispatch, 24/7',
	);

	$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return (string) get_theme_mod( 'cc_' . $key, $default );
}

/**
 * Echo a business detail, escaped.
 *
 * @param string $key Detail key.
 */
function cc_the_detail( $key ) {
	echo esc_html( cc_detail( $key ) );
}

/**
 * Does this view use a photographic (dark) hero?
 *
 * Mirrors the static build's `has-dark-hero` body class, which inverted the
 * logo and burger over a photo until the header gained its scrolled state.
 *
 * @return bool
 */
function cc_has_dark_hero() {
	$dark = false;

	if ( is_singular() ) {
		// A client-set featured image becomes the photographic hero.
		$dark = has_post_thumbnail();

		// Otherwise the shipped design decides. The approved build set this on
		// exactly five pages — the ones whose hero is a full-bleed photo — and
		// NOT on the home page, whose header sits over cream. Reading the
		// marker out of the partial keeps the two in step automatically.
		if ( ! $dark && cc_render_shipped_content_pending() ) {
			$dark = cc_shipped_is_dark_hero( cc_shipped_slug() );
		}
	}

	/**
	 * Filter the dark-hero flag.
	 *
	 * @param bool $dark Whether the hero is dark.
	 */
	return (bool) apply_filters( 'cc_has_dark_hero', $dark );
}

/**
 * The slug whose shipped partial applies to this view.
 *
 * @return string
 */
function cc_shipped_slug() {
	if ( is_front_page() ) {
		return 'home';
	}

	return (string) get_post_field( 'post_name', get_the_ID() );
}

/**
 * Is this page still showing shipped content (i.e. nobody has edited it)?
 *
 * @return bool
 */
function cc_render_shipped_content_pending() {
	$id = get_the_ID();

	if ( ! $id ) {
		return false;
	}

	$own = get_post_field( 'post_content', $id );

	return '' === trim( (string) $own ) && cc_has_shipped_content( $id );
}

/**
 * Does a shipped partial use the full-bleed photographic hero?
 *
 * @param string $slug Page slug.
 * @return bool
 */
function cc_shipped_is_dark_hero( $slug ) {
	static $cache = array();

	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}

	if ( ! preg_match( '/^[a-z0-9-]+$/', (string) $slug ) ) {
		return false;
	}

	$file = CC_THEME_DIR . '/content/' . $slug . '.php';

	$cache[ $slug ] = file_exists( $file )
		&& false !== strpos( (string) file_get_contents( $file ), 'cc-phero--media' );

	return $cache[ $slug ];
}

/**
 * Breadcrumb trail matching .cc-crumbs.
 */
function cc_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$sep = ' <span aria-hidden="true">&middot;</span> ';

	echo '<nav class="cc-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'chaitanya-coachways' ) . '">';
	printf( '<a href="%s">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'chaitanya-coachways' ) );

	if ( is_singular( 'post' ) ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		if ( $blog_id ) {
			echo wp_kses_post( $sep );
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( $blog_id ) ), esc_html( get_the_title( $blog_id ) ) );
		}
		echo wp_kses_post( $sep );
		echo '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			echo wp_kses_post( $sep );
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( $ancestor ) ), esc_html( get_the_title( $ancestor ) ) );
		}
		echo wp_kses_post( $sep );
		echo '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} else {
		echo wp_kses_post( $sep );
		echo '<span aria-current="page">' . esc_html( wp_strip_all_tags( cc_archive_title() ) ) . '</span>';
	}

	echo '</nav>';
}

/**
 * Archive title without the "Category:" style prefix.
 *
 * @return string
 */
function cc_archive_title() {
	// Posts shown directly on the front page: there is no posts page to name.
	if ( is_home() && is_front_page() ) {
		return __( 'Journal', 'chaitanya-coachways' );
	}
	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		return $blog_id ? get_the_title( $blog_id ) : __( 'Journal', 'chaitanya-coachways' );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return get_the_author();
	}
	if ( is_search() ) {
		/* translators: %s: search query. */
		return sprintf( __( 'Search: %s', 'chaitanya-coachways' ), get_search_query() );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'chaitanya-coachways' );
	}

	return get_the_archive_title();
}

/**
 * Page hero (.cc-phero).
 *
 * @param array $args title|lead|eyebrow|media (attachment ID or URL).
 */
function cc_page_hero( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'title'   => '',
			'lead'    => '',
			'eyebrow' => '',
			'media'   => 0,
		)
	);

	$has_media = ! empty( $args['media'] );
	$classes   = 'cc-phero' . ( $has_media ? ' cc-phero--media' : '' );
	?>
	<section class="<?php echo esc_attr( $classes ); ?>">
		<?php if ( $has_media ) : ?>
			<div class="cc-phero__bg">
				<?php
				if ( is_numeric( $args['media'] ) ) {
					echo wp_get_attachment_image(
						(int) $args['media'],
						'cc-wide',
						false,
						array(
							'alt'           => '',
							'aria-hidden'   => 'true',
							'fetchpriority' => 'high',
						)
					);
				} else {
					printf( '<img src="%s" alt="" aria-hidden="true" fetchpriority="high">', esc_url( $args['media'] ) );
				}
				?>
			</div>
		<?php endif; ?>

		<div class="cc-container">
			<div class="cc-phero__inner">
				<?php cc_breadcrumbs(); ?>

				<?php if ( $args['eyebrow'] ) : ?>
					<p class="cc-eyebrow" data-anim="fade-up"><?php echo esc_html( $args['eyebrow'] ); ?></p>
				<?php endif; ?>

				<h1 class="cc-phero__title" data-anim="fade-up" data-delay="90">
					<?php echo wp_kses_post( $args['title'] ); ?>
				</h1>

				<?php if ( $args['lead'] ) : ?>
					<p class="cc-lead" data-anim="fade-up" data-delay="160"><?php echo wp_kses_post( $args['lead'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Post meta line.
 */
function cc_post_meta() {
	$minutes = cc_reading_time();

	printf(
		'<p class="cc-post__meta"><time datetime="%1$s">%2$s</time> <span aria-hidden="true">&middot;</span> %3$s</p>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html(
			sprintf(
				/* translators: %d: reading time in minutes. */
				_n( '%d min read', '%d min read', $minutes, 'chaitanya-coachways' ),
				$minutes
			)
		)
	);
}

/**
 * Rough reading time in minutes.
 *
 * @return int
 */
function cc_reading_time() {
	$words = str_word_count( wp_strip_all_tags( get_the_content() ) );

	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Footer social icons. Returns the inline SVG set the design ships.
 */
function cc_social_links() {
	$networks = array(
		'facebook'  => '<path d="M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.25-1.5 1.55-1.5h1.65V4.6A22 22 0 0014.3 4.5c-2.4 0-4 1.45-4 4.1v2.3H7.6V14h2.7v8z"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.8" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="7" r="1.1"/>',
		'linkedin'  => '<path d="M6.9 8.5H3.8V21h3.1zM5.35 3.5a1.8 1.8 0 100 3.6 1.8 1.8 0 000-3.6zM20.2 21h-3.1v-6.1c0-1.45-.03-3.3-2-3.3-2.02 0-2.33 1.57-2.33 3.2V21H9.65V8.5h2.98v1.7h.04a3.27 3.27 0 012.94-1.6c3.14 0 3.72 2.06 3.72 4.75z"/>',
	);

	$labels = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
	);

	$out = '';
	foreach ( $networks as $key => $path ) {
		$url = get_theme_mod( 'cc_social_' . $key, '' );

		// Unset networks are skipped rather than rendered as dead href="#"
		// placeholders, which is what the static build shipped.
		if ( ! $url ) {
			continue;
		}

		$out .= sprintf(
			'<a href="%1$s" aria-label="%2$s" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">%3$s</svg></a>',
			esc_url( $url ),
			esc_attr( $labels[ $key ] ),
			$path
		);
	}

	if ( $out ) {
		echo '<div class="cc-footer__social">' . wp_kses( $out, cc_svg_kses() ) . '</div>';
	}
}

/**
 * Allowed SVG markup for wp_kses.
 *
 * @return array
 */
function cc_svg_kses() {
	$attrs = array(
		'viewbox'      => true,
		'fill'         => true,
		'stroke'       => true,
		'stroke-width' => true,
		'aria-hidden'  => true,
		'class'        => true,
	);

	return array(
		'a'      => array(
			'href'       => true,
			'aria-label' => true,
			'target'     => true,
			'rel'        => true,
		),
		'div'    => array( 'class' => true ),
		'svg'    => $attrs,
		'path'   => array( 'd' => true ) + $attrs,
		'rect'   => array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
		) + $attrs,
		'circle' => array(
			'cx' => true,
			'cy' => true,
			'r'  => true,
		) + $attrs,
	);
}

/**
 * Logo wordmark — the large Playfair word.
 *
 * Defaults to the brand lockup from the approved design rather than the site
 * name: a host that ships a placeholder title ("My website") would otherwise
 * put that placeholder in the masthead. Editable under Customize → Header.
 *
 * @return string
 */
function cc_logo_word() {
	return (string) get_theme_mod( 'cc_logo_word', 'Chaitanya' );
}

/**
 * Company slogan, shown under the masthead lockup and in the footer.
 *
 * Empty string hides it in both places.
 *
 * @return string
 */
function cc_slogan() {
	return (string) get_theme_mod( 'cc_slogan', 'Every Town & Village' );
}

/**
 * Cities we pick up from: Western Canada, plus Seattle as the only US city.
 *
 * EDIT HERE to change the list. It feeds the homepage quote bar, the contact
 * form and the festival booking form.
 *
 * @return string[]
 */
function cc_pickup_cities() {
	$cities = array(
		'Calgary, AB',
		'Banff, AB',
		'Edmonton, AB',
		'Red Deer, AB',
		'Lethbridge, AB',
		'Vancouver, BC',
		'Kelowna, BC',
		'Kamloops, BC',
		'Regina, SK',
		'Saskatoon, SK',
		'Winnipeg, MB',
		'Seattle, WA',
	);

	/**
	 * Filter the pickup cities.
	 *
	 * @param string[] $cities Cities.
	 */
	return (array) apply_filters( 'cc_pickup_cities', $cities );
}

/**
 * Print the pickup cities as <option> elements.
 */
function cc_the_pickup_options() {
	echo '<option value="">Choose a city</option>';

	foreach ( cc_pickup_cities() as $city ) {
		printf( '<option>%s</option>', esc_html( $city ) );
	}
}

/**
 * Default rotating footer quotes, one per line as "Quote | Author".
 *
 * @return string
 */
function cc_footer_quotes_default() {
	return implode(
		"\n",
		array(
			'The journey of a thousand miles begins with a single step. | Lao Tzu',
			'Be more humble than a blade of grass, more tolerant than a tree. | Sri Chaitanya Mahaprabhu, Śikṣāṣṭakam',
			'You have a right to your work, but never to its fruits. | Bhagavad Gita 2.47',
			'Very little is needed to make a happy life; it is all within yourself, in your way of thinking. | Marcus Aurelius',
			'Walk as if you are kissing the Earth with your feet. | Thich Nhat Hanh',
			'There is no way to peace; peace is the way. | A. J. Muste',
		)
	);
}

/**
 * Footer quotes, parsed from the Customizer textarea.
 *
 * @return array[] Each item: array( 'text' => string, 'by' => string ).
 */
function cc_footer_quotes() {
	$raw    = (string) get_theme_mod( 'cc_footer_quotes', cc_footer_quotes_default() );
	$quotes = array();

	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		$parts    = array_map( 'trim', explode( '|', $line, 2 ) );
		$quotes[] = array(
			'text' => $parts[0],
			'by'   => isset( $parts[1] ) ? $parts[1] : '',
		);
	}

	return $quotes;
}

/**
 * Theme image URL, preferring a new asset when it has been added to
 * assets/img/ and falling back to an existing one until then.
 *
 * Lets markup point at the client's replacement photos before the files
 * arrive, without ever rendering a broken image.
 *
 * @param string $file     Preferred file name in assets/img/.
 * @param string $fallback Existing file name in assets/img/.
 * @return string
 */
function cc_img( $file, $fallback = '' ) {
	if ( $fallback && ! file_exists( CC_THEME_DIR . '/assets/img/' . $file ) ) {
		$file = $fallback;
	}

	return CC_THEME_URI . '/assets/img/' . $file;
}

/**
 * Does a theme image exist yet?
 *
 * @param string $file File name in assets/img/.
 * @return bool
 */
function cc_img_exists( $file ) {
	return '' !== $file && file_exists( CC_THEME_DIR . '/assets/img/' . $file );
}

/**
 * Logo sub-line — the small letterspaced word beneath.
 *
 * @return string
 */
function cc_logo_sub() {
	return (string) get_theme_mod( 'cc_logo_sub', 'Coachways' );
}

/**
 * The post's primary category name, used as the .cc-tag chip.
 *
 * Defers to Yoast's or Rank Math's primary-term choice when one is set.
 *
 * @param int|null $post_id Post ID, defaults to current.
 * @return string
 */
function cc_post_primary_term( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$primary = (int) get_post_meta( $post_id, '_yoast_wpseo_primary_category', true );

	if ( ! $primary ) {
		$primary = (int) get_post_meta( $post_id, 'rank_math_primary_category', true );
	}

	if ( $primary ) {
		$term = get_term( $primary, 'category' );
		if ( $term && ! is_wp_error( $term ) ) {
			return $term->name;
		}
	}

	$terms = get_the_category( $post_id );

	if ( empty( $terms ) ) {
		return '';
	}

	// Skip the uncategorised bucket — it reads as noise in the chip.
	foreach ( $terms as $term ) {
		if ( 'uncategorized' !== $term->slug ) {
			return $term->name;
		}
	}

	return '';
}

/**
 * Supporting line for an archive hero.
 *
 * @return string
 */
function cc_archive_lead() {
	if ( is_home() && ! is_front_page() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$excerpt = $blog_id ? get_post_field( 'post_excerpt', $blog_id ) : '';

		return $excerpt ? $excerpt : __( 'Notes on chartering, shuttles and travelling the Rockies well.', 'chaitanya-coachways' );
	}

	if ( is_search() ) {
		global $wp_query;

		return sprintf(
			/* translators: %d: number of results. */
			_n( '%d result found.', '%d results found.', (int) $wp_query->found_posts, 'chaitanya-coachways' ),
			(int) $wp_query->found_posts
		);
	}

	$description = get_the_archive_description();

	return $description ? wp_strip_all_tags( $description ) : '';
}

/**
 * URL of a page by slug, falling back to the home page.
 *
 * Keeps hard-coded links out of templates: if the client renames or has not
 * yet created "services", the link degrades to home rather than 404-ing.
 *
 * @param string $slug Page slug.
 * @return string
 */
function cc_page_url( $slug ) {
	// The shipped page content links between pages heavily, so this is called
	// dozens of times per request — resolve each slug once.
	static $cache = array();

	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}

	$page = cc_find_page( $slug );

	$cache[ $slug ] = $page ? get_permalink( $page ) : home_url( '/' );

	return $cache[ $slug ];
}

/**
 * Find a published page by its slug, wherever it sits in the tree.
 *
 * get_page_by_path() matches a full path, so it misses any page that has been
 * given a parent — a link to /charter-bus/ would silently fall back to the
 * home page the moment someone nested it under Services. Matching on the slug
 * itself survives that.
 *
 * @param string $slug    Page slug.
 * @param bool   $refresh Bypass the per-request cache. Needed right after
 *                        creating pages, when an earlier miss is still cached.
 * @return WP_Post|null
 */
function cc_find_page( $slug, $refresh = false ) {
	static $cache = array();

	if ( ! $refresh && array_key_exists( $slug, $cache ) ) {
		return $cache[ $slug ];
	}

	$found = get_posts(
		array(
			'post_type'              => 'page',
			'name'                   => $slug,
			'post_status'            => array( 'publish', 'draft', 'private' ),
			'posts_per_page'         => 1,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'suppress_filters'       => false,
		)
	);

	$cache[ $slug ] = $found ? $found[0] : null;

	return $cache[ $slug ];
}

/**
 * Render the content shipped with the theme for a page, if any.
 *
 * The approved build's 15 pages live as partials in content/. A page renders
 * its partial only while it has no content of its own, so the site is complete
 * the moment the theme is activated — and the moment anyone edits that page in
 * Elementor or the block editor, their version takes over for good.
 *
 * @param int|null $post_id Post ID, defaults to current.
 * @return bool True if a partial was rendered.
 */
function cc_render_shipped_content( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	// Anything the client has written wins — never override their work.
	$own = get_post_field( 'post_content', $post_id );
	if ( '' !== trim( (string) $own ) ) {
		return false;
	}

	$slug = get_post_field( 'post_name', $post_id );

	// Front page partial is named "home" whatever the page is called.
	if ( is_front_page() ) {
		$slug = 'home';
	}

	if ( ! preg_match( '/^[a-z0-9-]+$/', (string) $slug ) ) {
		return false;
	}

	$file = CC_THEME_DIR . '/content/' . $slug . '.php';

	if ( ! file_exists( $file ) ) {
		return false;
	}

	load_template( $file, false );

	return true;
}

/**
 * Does this page have shipped content waiting for it?
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function cc_has_shipped_content( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$slug    = is_front_page() ? 'home' : get_post_field( 'post_name', $post_id );

	if ( ! preg_match( '/^[a-z0-9-]+$/', (string) $slug ) ) {
		return false;
	}

	return file_exists( CC_THEME_DIR . '/content/' . $slug . '.php' );
}

/**
 * Comment renderer.
 *
 * wp_list_comments() opens and closes the list item itself when no closing
 * tag is printed here, so this callback emits the item's inner markup only.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    Formatting args.
 * @param int        $depth   Nesting depth.
 */
function cc_comment_markup( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'cc-comment' ); ?>>
		<div class="cc-comment__body">
			<div class="cc-comment__meta">
				<?php
				if ( 0 !== (int) $args['avatar_size'] ) {
					echo get_avatar( $comment, (int) $args['avatar_size'] );
				}
				?>
				<strong><?php echo esc_html( get_comment_author( $comment ) ); ?></strong>
				<span aria-hidden="true">&middot;</span>
				<time datetime="<?php echo esc_attr( get_comment_time( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_comment_date( '', $comment ) ); ?>
				</time>
			</div>

			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="cc-post__meta"><?php esc_html_e( 'Awaiting moderation.', 'chaitanya-coachways' ); ?></p>
			<?php endif; ?>

			<div class="cc-prose">
				<?php comment_text(); ?>
			</div>

			<?php
			comment_reply_link(
				array_merge(
					$args,
					array(
						'depth'      => $depth,
						'max_depth'  => $args['max_depth'],
						'before'     => '<p class="cc-comment__reply">',
						'after'      => '</p>',
						'reply_text' => esc_html__( 'Reply', 'chaitanya-coachways' ),
					)
				)
			);
			?>
		</div>
	<?php
	// No closing tag: wp_list_comments() appends it.
}
