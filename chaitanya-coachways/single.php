<?php
/**
 * Single post.
 *
 * Mirrors blog-single.html exactly: fixed .cc-progress bar, photographic
 * .cc-phero--media hero, then the .cc-article grid holding .cc-prose beside a
 * sticky .cc-sidebar. The reading-progress script in main.js measures the
 * element carrying [data-progress-target], so that attribute must stay on the
 * article body.
 *
 * Overridden by an Elementor Pro Single template when one is published.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	return;
}

while ( have_posts() ) :
	the_post();

	if ( cc_built_with_elementor() ) {
		the_content();
		get_footer();
		return;
	}
	?>

	<div class="cc-progress" role="presentation"></div>

	<?php
	cc_page_hero(
		array(
			'title'   => get_the_title(),
			'eyebrow' => cc_post_primary_term(),
			'media'   => has_post_thumbnail() ? get_post_thumbnail_id() : 0,
		)
	);
	?>

	<section class="cc-section">
		<div class="cc-container">
			<div class="cc-article">

				<article <?php post_class( 'cc-prose' ); ?> data-anim="fade-up" data-progress-target>
					<?php cc_post_meta(); ?>

					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="cc-pagelinks">',
							'after'  => '</nav>',
						)
					);
					?>
				</article>

				<aside class="cc-sidebar">
					<?php if ( is_active_sidebar( 'cc-blog-sidebar' ) ) : ?>
						<?php dynamic_sidebar( 'cc-blog-sidebar' ); ?>
					<?php else : ?>
						<div class="cc-swidget cc-swidget--cta">
							<h4><?php esc_html_e( 'Planning a trip?', 'chaitanya-coachways' ); ?></h4>
							<p><?php esc_html_e( 'Tell us where you are going and we will send a quote within one business day.', 'chaitanya-coachways' ); ?></p>
							<a class="cc-btn cc-btn--block" href="<?php echo esc_url( cc_cta_url() ); ?>">
								<?php esc_html_e( 'Get a Quote', 'chaitanya-coachways' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</aside>

			</div>
		</div>
	</section>

	<?php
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
