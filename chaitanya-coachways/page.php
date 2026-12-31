<?php
/**
 * Single page.
 *
 * Three cases, in priority order:
 *
 *  1. Built in Elementor  — render it edge to edge, no theme chrome around it.
 *  2. Has its own content — the block-editor path: .cc-phero hero plus a
 *                           .cc-prose content well.
 *  3. Empty               — render the design shipped in content/<slug>.php,
 *                           so the site is complete on activation. The first
 *                           edit anyone makes moves the page to case 1 or 2
 *                           permanently.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	if ( cc_built_with_elementor() ) {

		the_content();

	} elseif ( cc_render_shipped_content() ) {

		// Rendered from content/<slug>.php.

	} else {

		cc_page_hero(
			array(
				'title' => get_the_title(),
				'lead'  => has_excerpt() ? get_the_excerpt() : '',
				'media' => has_post_thumbnail() ? get_post_thumbnail_id() : 0,
			)
		);
		?>

		<section class="cc-section">
			<div class="cc-container">
				<div class="cc-prose" data-anim="fade-up">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="cc-pagelinks">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</div>
		</section>

		<?php
	}

	if ( comments_open() || get_comments_number() ) {
		?>
		<section class="cc-section cc-section--sand">
			<div class="cc-container">
				<?php comments_template(); ?>
			</div>
		</section>
		<?php
	}

endwhile;

get_footer();
