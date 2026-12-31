<?php
/**
 * Main loop — blog listing, archives and the fallback for any unmatched view.
 *
 * Mirrors blog.html: a .cc-posts grid, the first post on page one promoted to
 * the full-width .cc-post--wide card, then .cc-pagination.
 *
 * Overridden by an Elementor Pro Archive template when one is published.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) {
	get_footer();
	return;
}

cc_page_hero(
	array(
		'title'   => cc_archive_title(),
		'lead'    => cc_archive_lead(),
		'eyebrow' => is_home() ? __( 'From the road', 'chaitanya-coachways' ) : '',
	)
);
?>

<section class="cc-section">
	<div class="cc-container">

		<?php if ( have_posts() ) : ?>

			<div class="cc-posts" data-stagger="120">
				<?php
				$cc_index = 0;

				while ( have_posts() ) :
					the_post();

					// Promote the newest post on page one, as the design does.
					$cc_featured = ( 0 === $cc_index && ! is_paged() && ! is_search() );

					get_template_part(
						'template-parts/content',
						'card',
						array( 'wide' => $cc_featured )
					);

					++$cc_index;
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'           => 1,
					'prev_text'          => esc_html__( 'Previous', 'chaitanya-coachways' ),
					'next_text'          => esc_html__( 'Next', 'chaitanya-coachways' ),
					'screen_reader_text' => esc_html__( 'Posts navigation', 'chaitanya-coachways' ),
					'class'              => 'cc-pagination',
				)
			);
			?>

		<?php else : ?>

			<div class="cc-prose" data-anim="fade-up">
				<p><?php esc_html_e( 'Nothing published here yet.', 'chaitanya-coachways' ); ?></p>
				<?php get_search_form(); ?>
			</div>

		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
