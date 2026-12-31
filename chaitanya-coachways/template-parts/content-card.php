<?php
/**
 * Post card.
 *
 * Reproduces the .cc-post markup from blog.html exactly — including the
 * absolutely-positioned .cc-post__link overlay that makes the whole card
 * clickable while keeping a real, screen-reader-visible link label.
 *
 * Pass 'wide' => true via get_template_part() args for the featured card.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

$cc_wide    = ! empty( $args['wide'] );
$cc_classes = 'cc-post' . ( $cc_wide ? ' cc-post--wide' : '' );
$cc_term    = cc_post_primary_term();
?>
<article <?php post_class( $cc_classes ); ?> data-anim="fade-up">

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="cc-post__media">
			<?php
			the_post_thumbnail(
				$cc_wide ? 'cc-wide' : 'cc-card',
				array( 'loading' => 'lazy' )
			);
			?>
		</div>
	<?php endif; ?>

	<div>
		<div class="cc-post__meta">
			<?php if ( $cc_term ) : ?>
				<span class="cc-tag"><?php echo esc_html( $cc_term ); ?></span>
			<?php endif; ?>
			<span><?php echo esc_html( get_the_date() ); ?></span>
		</div>

		<h2 class="cc-post__title"><?php the_title(); ?></h2>

		<p class="cc-post__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>

	<a class="cc-post__link" href="<?php the_permalink(); ?>">
		<span class="cc-skip">
			<?php
			/* translators: %s: post title. */
			printf( esc_html__( 'Read %s', 'chaitanya-coachways' ), esc_html( get_the_title() ) );
			?>
		</span>
	</a>

</article>
